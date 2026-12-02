<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;
use Throwable;

class AuthenticatedSessionController extends Controller
{
    /**
     * Set by destroy(): this browser session logged out on purpose. Holds the path of the
     * page the logout happened on (or true when unknown). See redirectAfterLogin(), D-33.
     */
    private const LOGGED_OUT_KEY = 'logged_out';

    /** Google sign-in cancelled or failed (D-85). */
    private const GOOGLE_FAILED = 'Masuk dengan Google dibatalkan atau gagal. Silakan coba lagi.';

    /**
     * Login Parent.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        $credentials = [
            'email' => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
            'role' => 'parent',
        ];

        // "Ingat sesi saya" ticked: stay logged in after the browser closes (D-59).
        if (! Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'email' => 'Email atau kata sandi tidak sesuai dengan akun orang tua.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // Kembali ke halaman yang tadi dibuka (jika halaman Orang Tua), selain itu ke dashboard.
        return $this->redirectAfterLogin($request, false, route('parent.dashboard'));
    }

    /**
     * Login Admin dengan whitelist dua email resmi.
     */
    public function adminStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($validated['email']));

        // Ambil daftar email Admin dari konfigurasi privat.
        $allowedEmails = config('admin_access.allowed_emails', []);

        // Password harus benar dan role harus admin.
        $credentials = [
            'email' => $email,
            'password' => $validated['password'],
            'role' => 'admin',
        ];

        // Email harus termasuk whitelist. Untuk email di luar whitelist, pemeriksaan
        // kata sandi tetap dijalankan (hasilnya diabaikan) supaya jawaban selalu
        // memakan waktu yang sama: Laravel membuat pemeriksaan yang gagal berlangsung
        // minimal 0,2 detik. Tanpa ini, penolakan yang lebih cepat membocorkan email
        // mana yang termasuk daftar Admin.
        $allowed = in_array($email, $allowedEmails, true);
        if (! $allowed) {
            Auth::guard('web')->validate($credentials);
        }

        if (! $allowed || ! Auth::guard('web')->attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau kata sandi tidak sesuai atau akun tidak diizinkan sebagai administrator.',
                ])
                ->onlyInput('email');
        }

        // Perbarui session setelah autentikasi berhasil.
        $request->session()->regenerate();

        // Kembali ke halaman Admin yang tadi dibuka, selain itu ke dashboard Admin.
        return $this->redirectAfterLogin($request, true, route('admin.dashboard'));
    }

    /**
     * "Google" on Masuk and Registrasi (D-85): sends the parent to Google's own sign-in page.
     * Socialite keeps a random "state" in the session, so only our own request is accepted back.
     */
    public function googleRedirect(): SymfonyRedirectResponse
    {
        if ($home = $this->homeOfLoggedInUser()) {
            return $home;
        }
        if (! self::googleReady()) {
            return $this->googleFailed('Masuk dengan Google belum diatur.');
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Google sends the parent back here (D-85).
     * - Parent account with this email: logged in, then where a normal login goes.
     * - Admin account: refused (admins only use Masuk Admin).
     * - No account: a parent account without a password is made, then Edit Profil asks Ayah/Ibu.
     * Google's email must be verified; accounts are matched by email (no extra column).
     */
    public function googleCallback(Request $request): RedirectResponse
    {
        if ($home = $this->homeOfLoggedInUser()) {
            return $home;
        }
        if (! self::googleReady()) {
            return $this->googleFailed('Masuk dengan Google belum diatur.');
        }
        // Cancel on Google's page comes back with ?error=access_denied and no code.
        if ($request->has('error') || ! $request->filled('code')) {
            return $this->googleFailed(self::GOOGLE_FAILED);
        }

        try {
            /** @var GoogleUser $google */
            $google = Socialite::driver('google')->user();
        } catch (Throwable) {
            // wrong or expired state, a used code, or Google can't be reached
            return $this->googleFailed(self::GOOGLE_FAILED);
        }

        $email = strtolower(trim((string) $google->getEmail()));
        $verified = filter_var($google->getRaw()['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (! $verified || mb_strlen($email) > 150 || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->googleFailed('Email akun Google ini belum terverifikasi. Gunakan akun Google lain, atau masuk dengan email dan kata sandi.');
        }

        $user = User::query()->where('email', $email)->first();
        if ($user !== null && $user->role !== 'parent') {
            return $this->googleFailed('Akun admin masuk lewat halaman Masuk Admin.');
        }

        $isNew = $user === null;
        if ($isNew) {
            $name = mb_substr(trim((string) $google->getName()) ?: Str::before($email, '@'), 0, 100);
            $user = new User([
                'username' => User::uniqueUsername($name),
                'name' => $name,
                'email' => $email,
            ]);
            $user->role = 'parent';   // never taken from the request, like registration
        }
        // Google checked this email, so Edit Profil can show "Terverifikasi".
        $user->email_verified_at ??= now();

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            // the same new email was signed up a moment ago (e.g. a double click): use that account
            $user = User::query()->where('email', $email)->where('role', 'parent')->first();
            if ($user === null) {
                return $this->googleFailed(self::GOOGLE_FAILED);
            }
            $isNew = false;
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        if ($isNew) {
            $request->session()->forget(['url.intended', self::LOGGED_OUT_KEY]);

            return redirect('/edit-profil')->with('status', 'Akun berhasil dibuat. Pilih Ayah atau Ibu, lalu simpan.');
        }

        return $this->redirectAfterLogin($request, false, route('parent.dashboard'));
    }

    /** Google sign-in needs the Client ID and secret in .env (SETUP.md, part 3). */
    private static function googleReady(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    private function googleFailed(string $message): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['email' => $message]);
    }

    /** Someone already logged in doesn't sign in again: their own dashboard. */
    private function homeOfLoggedInUser(): ?RedirectResponse
    {
        $role = Auth::guard('web')->user()?->role;

        return match ($role) {
            'parent' => redirect()->route('parent.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => null,
        };
    }

    /**
     * Halaman tujuan setelah login: alamat yang tadi dibuka (disimpan oleh
     * EnsureUserRole lewat redirect()->guest()), tetapi hanya jika sesuai jenis
     * akunnya (/admin/... untuk Admin, selain itu untuk Orang Tua). Jika tidak
     * sesuai, ke $fallback, supaya pengguna tidak dipantulkan ke login lagi.
     */
    private function redirectAfterLogin(Request $request, bool $isAdmin, string $fallback): RedirectResponse
    {
        $intended = $request->session()->pull('url.intended');
        $loggedOutFrom = $request->session()->pull(self::LOGGED_OUT_KEY);

        // Logged out on purpose earlier in this browser session (D-33):
        // - coming back to the page they logged out from (e.g. with Back) -> dashboard;
        // - any other page they opened (e.g. a typed address) -> that page, as usual;
        // - page of the logout unknown -> dashboard.
        if ($loggedOutFrom !== null
            && (! is_string($loggedOutFrom) || ! is_string($intended) || self::pathOf($intended) === $loggedOutFrom)) {
            return redirect()->to($fallback);
        }

        if (is_string($intended)) {
            $path = self::pathOf($intended);
            $isAdminPage = $path === '/admin' || str_starts_with($path, '/admin/');

            if ($isAdminPage === $isAdmin) {
                return redirect()->to($intended);
            }
        }

        return redirect()->to($fallback);
    }

    /** "/admin/user-management" for "http://host/admin/user-management?x=1". */
    private static function pathOf(string $url): string
    {
        return '/'.ltrim((string) parse_url($url, PHP_URL_PATH), '/');
    }

    /**
     * Logout Parent maupun Admin.
     */

    public function destroy(Request $request): RedirectResponse
    {
        $guard = Auth::guard('web');

        // Simpan informasi role sebelum sesi diakhiri.
        $isAdmin = $guard->user()?->role === 'admin';

        // Halaman tempat tombol Keluar ditekan (form logout dikirim dari halaman itu).
        $referer = $request->headers->get('referer');
        $loggedOutFrom = is_string($referer) && $referer !== '' ? self::pathOf($referer) : true;

        $guard->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Tandai: keluar atas kemauan sendiri, dari halaman ini. Login berikutnya lewat
        // halaman yang sama (mis. tombol Back) ke dashboard; lewat halaman lain ke halaman
        // itu (lihat redirectAfterLogin(), D-33).
        $request->session()->put(self::LOGGED_OUT_KEY, $loggedOutFrom);

        // Admin kembali ke halaman login Admin.
        if ($isAdmin) {
            return redirect()
                ->route('admin.login')
                ->with('status', 'Anda telah keluar dari Admin Panel.');
        }

        // Parent kembali ke halaman utama.
        return redirect()
            ->route('home')
            ->with('status', 'Anda telah keluar dari akun.');
    }
}