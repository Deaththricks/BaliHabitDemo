<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordOtpMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

/**
 * Parent "Lupa Sandi" with a 6-digit code by email (D-61). The admin one
 * (AdminPasswordOtpController, D-72) reuses all of this and only changes the
 * protected "who/where" methods at the bottom.
 *
 * 1. send(): "Lupa Sandi?" on Masuk uses the email typed there; on Ubah Sandi it uses the
 *    logged-in parent's email. The code only ever goes to the email saved on an account
 *    of the right kind. It is stored scrambled (Hash) in Laravel's password_reset_tokens
 *    table, one row per email; the real code exists only in the email.
 * 2. verify(): the code must match, be under CODE_MINUTES old, and works once.
 *    MAX_WRONG wrong tries make it invalid.
 * 3. reset(): saves the new password and logs the account out on every device.
 *
 * Which email is being reset is kept in the session (SESSION_KEY); the page only shows it
 * masked, with a random number of stars. An email without a matching account looks the
 * same on screen but gets no email, so the page never tells strangers who has an account.
 * Limits per email: one code per RESEND_SECONDS and MAX_CODES_PER_HOUR an hour, counted
 * with Laravel's rate limiter (the cache table, like Bantuan's limit).
 */
class PasswordOtpController extends Controller
{
    protected const SESSION_KEY = 'password_otp';

    /** Start of the rate-limiter keys, so parent and admin counts never mix. */
    protected const LIMITER_PREFIX = 'password-otp';

    private const CODE_MINUTES = 10;

    private const RESEND_SECONDS = 60;

    private const MAX_CODES_PER_HOUR = 5;

    private const MAX_WRONG = 5;

    /** "Lupa Sandi?" and "Kirim Ulang OTP": sends a new code, then opens the code page. */
    public function send(Request $request): RedirectResponse
    {
        $state = $request->session()->get(static::SESSION_KEY);
        $loggedInEmail = $this->loggedInEmail($request);

        if ($loggedInEmail !== null) {
            $email = $loggedInEmail;
            $from = 'ubah-sandi';
        } elseif ($request->boolean('resend') && $state) {
            $email = $state['email'];
            $from = $state['from'];
        } else {
            $email = $request->validate([
                'email' => ['required', 'email', 'max:150'],
            ], [
                'email.required' => 'Isi email akun Anda dulu, lalu tekan Lupa Sandi?',
                'email.email' => 'Format email tidak valid.',
                'email.max' => 'Email maksimal 150 karakter.',
            ])['email'];
            $from = 'login';
        }
        $email = strtolower(trim($email));
        $again = $state !== null && $state['email'] === $email;
        $resendKey = $this->limiterKey('resend', $email);
        $hourKey = $this->limiterKey('hour', $email);

        if (RateLimiter::tooManyAttempts($resendKey, 1)) {
            $this->remember($request, $email, $from, $again ? $state['masked'] : null);
            $seconds = max(1, RateLimiter::availableIn($resendKey));

            return $this->toCodePage()
                ->with('status', "Kode OTP sudah dikirim. Kode baru bisa diminta lagi dalam {$seconds} detik.");
        }
        if (RateLimiter::tooManyAttempts($hourKey, self::MAX_CODES_PER_HOUR)) {
            $this->remember($request, $email, $from, $again ? $state['masked'] : null);
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($hourKey) / 60));

            return $this->toCodePage()
                ->withErrors(['otp' => "Terlalu banyak permintaan kode untuk email ini. Coba lagi dalam {$minutes} menit."]);
        }
        RateLimiter::hit($resendKey, self::RESEND_SECONDS);
        RateLimiter::hit($hourKey, 3600);

        $account = $this->account($email);
        if ($account) {
            $code = sprintf('%06d', random_int(0, 999999));   // secure random, e.g. 048213
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Hash::make($code), 'created_at' => now()],
            );

            try {
                Mail::to($account->email)->send(new PasswordOtpMail($account->name, $code, self::CODE_MINUTES));
            } catch (Throwable $e) {
                report($e);
                DB::table('password_reset_tokens')->where('email', $email)->delete();
                RateLimiter::clear($resendKey);   // they may try again right away
                $this->remember($request, $email, $from, $again ? $state['masked'] : null);

                return $this->toCodePage()
                    ->withErrors(['otp' => 'Kode gagal dikirim. Coba lagi nanti.']);
            }
        }

        RateLimiter::clear($this->limiterKey('wrong', $email));   // a new code gets MAX_WRONG fresh tries
        $this->remember($request, $email, $from, null);

        $redirect = $this->toCodePage();

        return $again
            ? $redirect->with('status', $from === 'login'
                ? 'Jika email ini terdaftar, kode OTP baru telah dikirim.'
                : 'Kode OTP baru telah dikirim.')
            : $redirect;
    }

    /** The code page: step 2 (type the code) or step 3 (new password). */
    public function show(Request $request): View|RedirectResponse
    {
        $state = $request->session()->get(static::SESSION_KEY);
        if ($state === null) {
            return $this->noResetInProgress($request);
        }

        if ($state['verified_at'] !== null && ! self::stillVerified($state)) {
            $state['verified_at'] = null;
            $request->session()->put(static::SESSION_KEY, $state);

            return $this->toCodePage()
                ->withErrors(['otp' => 'Waktu untuk membuat kata sandi baru sudah habis. Tekan Kirim Ulang OTP untuk kode baru.']);
        }

        $resendKey = $this->limiterKey('resend', $state['email']);

        return view($this->pageView(), [
            'step' => $state['verified_at'] !== null ? 3 : 2,
            'maskedEmail' => $state['masked'],
            'fromLogin' => $state['from'] === 'login',
            'backUrl' => $this->backUrl($state['from']),
            'resendWait' => RateLimiter::tooManyAttempts($resendKey, 1) ? RateLimiter::availableIn($resendKey) : 0,
        ]);
    }

    /** Step 2: checks the typed code. */
    public function verify(Request $request): RedirectResponse
    {
        $state = $request->session()->get(static::SESSION_KEY);
        if ($state === null) {
            return $this->noResetInProgress($request);
        }
        if ($state['verified_at'] !== null) {
            return $this->toCodePage();
        }

        $otp = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan 6 digit kode OTP secara lengkap.',
            'otp.digits' => 'Masukkan 6 digit kode OTP secara lengkap.',
        ])['otp'];

        $email = $state['email'];
        $wrongKey = $this->limiterKey('wrong', $email);
        $usedUp = 'Kode salah '.self::MAX_WRONG.' kali, jadi kode ini tidak berlaku lagi. Tekan Kirim Ulang OTP untuk kode baru.';

        if (RateLimiter::tooManyAttempts($wrongKey, self::MAX_WRONG)) {
            return $this->toCodePage()->withErrors(['otp' => $usedUp]);
        }

        $row = DB::table('password_reset_tokens')->where('email', $email)->first();
        $fresh = $row !== null && Carbon::parse($row->created_at)->addMinutes(self::CODE_MINUTES)->isFuture();

        if ($fresh && Hash::check($otp, $row->token)) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();   // a code works once
            RateLimiter::clear($wrongKey);
            $state['verified_at'] = now()->getTimestamp();
            $request->session()->put(static::SESSION_KEY, $state);

            return $this->toCodePage();
        }

        // Wrong, too old, or no code at all (also for emails without an account): the same answer.
        RateLimiter::hit($wrongKey, self::CODE_MINUTES * 60);
        $left = self::MAX_WRONG - RateLimiter::attempts($wrongKey);
        if ($left > 0) {
            return $this->toCodePage()
                ->withErrors(['otp' => "Kode salah atau sudah tidak berlaku. Sisa percobaan: {$left}."]);
        }

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return $this->toCodePage()->withErrors(['otp' => $usedUp]);
    }

    /** Step 3: saves the new password, then everyone using this account must log in again. */
    public function reset(Request $request): RedirectResponse
    {
        $state = $request->session()->get(static::SESSION_KEY);
        if ($state === null) {
            return $this->noResetInProgress($request);
        }
        if (! self::stillVerified($state)) {
            return $this->toCodePage();   // no code yet, or time is up (show() explains)
        }

        $data = $request->validate(['password' => $this->passwordRules()], $this->passwordMessages());

        $account = $this->account($state['email']);
        if ($account === null) {   // only if the account was removed after the code was checked
            $request->session()->forget(static::SESSION_KEY);

            return redirect()->route($this->loginRoute())->with('status', 'Akun tidak ditemukan.');
        }

        $account->password = $data['password'];            // the User model hashes it
        $account->setRememberToken(Str::random(60));        // old "Ingat sesi saya" cookies stop working
        $account->save();

        // Log this account out on every device, and start this browser afresh.
        DB::table('sessions')->where('user_id', $account->user_id)->delete();
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($this->loginRoute())
            ->with('status', 'Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.');
    }

    // ----- Who and where: the admin version (AdminPasswordOtpController) changes these -----

    /** The account a code may go to: here, a parent account with this email. */
    protected function account(string $email): ?User
    {
        return User::query()->where('email', $email)->where('role', 'parent')->first();
    }

    /** A logged-in parent (from Ubah Sandi) always gets the code at their own email. */
    protected function loggedInEmail(Request $request): ?string
    {
        $user = $request->user();

        return $user?->role === 'parent' ? $user->email : null;
    }

    /**
     * Parent passwords: at least 8 characters, with at least 1 number and 1 capital letter
     * (D-74), the same as sign-up and Ubah Sandi.
     */
    protected function passwordRules(): array
    {
        return ['required', 'string', 'min:8', 'regex:/[0-9]/', 'regex:/[A-Z]/', 'confirmed'];
    }

    protected function passwordMessages(): array
    {
        return [
            'password.required' => 'Kata sandi tidak boleh kosong.',
            'password.min' => 'Kata sandi minimal harus 8 karakter.',
            'password.regex' => 'Kata sandi harus berisi minimal 1 angka dan 1 huruf kapital.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }

    protected function pageView(): string
    {
        return 'user.lupa_sandi';
    }

    /** The code page's own address (route name). */
    protected function codePageRoute(): string
    {
        return 'password.request';
    }

    protected function loginRoute(): string
    {
        return 'login';
    }

    /** Where "Kembali" goes: Masuk, or Ubah Sandi when it was started from there. */
    protected function backUrl(string $from): string
    {
        return $from === 'login' ? route('login') : url('/ubah-sandi');
    }

    /** The code page without a reset in progress (typed address, old tab): back to the start. */
    protected function noResetInProgress(Request $request): RedirectResponse
    {
        if ($request->user()?->role === 'parent') {
            return redirect('/ubah-sandi');
        }

        return redirect()->route('login')
            ->with('status', 'Ketik email akun Anda di sini, lalu tekan "Lupa Sandi?".');
    }

    // ----- Shared helpers -----

    private function toCodePage(): RedirectResponse
    {
        return redirect()->route($this->codePageRoute());
    }

    /** Keeps which email is being reset in this browser; a new mask unless one is given. */
    private function remember(Request $request, string $email, string $from, ?string $masked): void
    {
        $request->session()->put(static::SESSION_KEY, [
            'email' => $email,
            'masked' => $masked ?? self::mask($email),
            'from' => $from,                 // 'login' or 'ubah-sandi': where "Kembali" goes
            'verified_at' => null,           // set when the right code is typed
        ]);
    }

    /** The right code was typed less than CODE_MINUTES ago. */
    private static function stillVerified(array $state): bool
    {
        return $state['verified_at'] !== null
            && now()->getTimestamp() - $state['verified_at'] < self::CODE_MINUTES * 60;
    }

    /**
     * "trisna@gmail.com" becomes "tr" + 4 to 10 stars + "@gmail.com". The number of stars
     * is random, so nobody can work out the email's length.
     */
    private static function mask(string $email): string
    {
        return mb_substr(Str::before($email, '@'), 0, 2)
            .str_repeat('*', random_int(4, 10))
            .'@'.Str::after($email, '@');
    }

    /** Rate-limiter key for an email; the email itself isn't stored in the cache table (sha1). */
    private function limiterKey(string $kind, string $email): string
    {
        return static::LIMITER_PREFIX.'-'.$kind.':'.sha1($email);
    }
}
