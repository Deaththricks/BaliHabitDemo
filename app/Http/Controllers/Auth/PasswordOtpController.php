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
 * Parent "Lupa Sandi" with a 6-digit code by email (D-61).
 *
 * 1. send(): "Lupa Sandi?" on Masuk uses the email typed there; on Ubah Sandi it uses the
 *    logged-in parent's email. The code only ever goes to the email saved on a parent
 *    account. It is stored scrambled (Hash) in Laravel's password_reset_tokens table,
 *    one row per email; the real code exists only in the email.
 * 2. verify(): the code must match, be under CODE_MINUTES old, and works once.
 *    MAX_WRONG wrong tries make it invalid.
 * 3. reset(): saves the new password and logs the parent out on every device.
 *
 * Which email is being reset is kept in the session (SESSION_KEY); the page only shows it
 * masked, with a random number of stars. An email without a parent account looks the same
 * on screen but gets no email, so the page never tells strangers who has an account.
 * Limits per email: one code per RESEND_SECONDS and MAX_CODES_PER_HOUR an hour, counted
 * with Laravel's rate limiter (the cache table, like Bantuan's limit).
 */
class PasswordOtpController extends Controller
{
    private const SESSION_KEY = 'password_otp';

    private const CODE_MINUTES = 10;

    private const RESEND_SECONDS = 60;

    private const MAX_CODES_PER_HOUR = 5;

    private const MAX_WRONG = 5;

    /** "Lupa Sandi?" and "Kirim Ulang OTP": sends a new code, then opens the code page. */
    public function send(Request $request): RedirectResponse
    {
        $state = $request->session()->get(self::SESSION_KEY);
        $user = $request->user();

        if ($user?->role === 'parent') {
            $email = $user->email;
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
        $key = self::limiterKey($email);

        if (RateLimiter::tooManyAttempts('password-otp-resend:'.$key, 1)) {
            $this->remember($request, $email, $from, $again ? $state['masked'] : null);
            $seconds = max(1, RateLimiter::availableIn('password-otp-resend:'.$key));

            return redirect()->route('password.request')
                ->with('status', "Kode OTP sudah dikirim. Kode baru bisa diminta lagi dalam {$seconds} detik.");
        }
        if (RateLimiter::tooManyAttempts('password-otp-hour:'.$key, self::MAX_CODES_PER_HOUR)) {
            $this->remember($request, $email, $from, $again ? $state['masked'] : null);
            $minutes = max(1, (int) ceil(RateLimiter::availableIn('password-otp-hour:'.$key) / 60));

            return redirect()->route('password.request')
                ->withErrors(['otp' => "Terlalu banyak permintaan kode untuk email ini. Coba lagi dalam {$minutes} menit."]);
        }
        RateLimiter::hit('password-otp-resend:'.$key, self::RESEND_SECONDS);
        RateLimiter::hit('password-otp-hour:'.$key, 3600);

        $parent = User::query()->where('email', $email)->where('role', 'parent')->first();
        if ($parent) {
            $code = sprintf('%06d', random_int(0, 999999));   // secure random, e.g. 048213
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Hash::make($code), 'created_at' => now()],
            );

            try {
                Mail::to($parent->email)->send(new PasswordOtpMail($parent->name, $code, self::CODE_MINUTES));
            } catch (Throwable $e) {
                report($e);
                DB::table('password_reset_tokens')->where('email', $email)->delete();
                RateLimiter::clear('password-otp-resend:'.$key);   // they may try again right away
                $this->remember($request, $email, $from, $again ? $state['masked'] : null);

                return redirect()->route('password.request')
                    ->withErrors(['otp' => 'Kode gagal dikirim. Coba lagi nanti.']);
            }
        }

        RateLimiter::clear('password-otp-wrong:'.$key);   // a new code gets MAX_WRONG fresh tries
        $this->remember($request, $email, $from, null);

        $redirect = redirect()->route('password.request');

        return $again
            ? $redirect->with('status', $from === 'login'
                ? 'Jika email ini terdaftar, kode OTP baru telah dikirim.'
                : 'Kode OTP baru telah dikirim.')
            : $redirect;
    }

    /** The code page: step 2 (type the code) or step 3 (new password). */
    public function show(Request $request): View|RedirectResponse
    {
        $state = $request->session()->get(self::SESSION_KEY);
        if ($state === null) {
            return $this->noResetInProgress($request);
        }

        if ($state['verified_at'] !== null && ! self::stillVerified($state)) {
            $state['verified_at'] = null;
            $request->session()->put(self::SESSION_KEY, $state);

            return redirect()->route('password.request')
                ->withErrors(['otp' => 'Waktu untuk membuat kata sandi baru sudah habis. Tekan Kirim Ulang OTP untuk kode baru.']);
        }

        $resendKey = 'password-otp-resend:'.self::limiterKey($state['email']);

        return view('user.lupa_sandi', [
            'step' => $state['verified_at'] !== null ? 3 : 2,
            'maskedEmail' => $state['masked'],
            'fromLogin' => $state['from'] === 'login',
            'backUrl' => $state['from'] === 'login' ? route('login') : url('/ubah-sandi'),
            'resendWait' => RateLimiter::tooManyAttempts($resendKey, 1) ? RateLimiter::availableIn($resendKey) : 0,
        ]);
    }

    /** Step 2: checks the typed code. */
    public function verify(Request $request): RedirectResponse
    {
        $state = $request->session()->get(self::SESSION_KEY);
        if ($state === null) {
            return $this->noResetInProgress($request);
        }
        if ($state['verified_at'] !== null) {
            return redirect()->route('password.request');
        }

        $otp = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan 6 digit kode OTP secara lengkap.',
            'otp.digits' => 'Masukkan 6 digit kode OTP secara lengkap.',
        ])['otp'];

        $email = $state['email'];
        $wrongKey = 'password-otp-wrong:'.self::limiterKey($email);
        $usedUp = 'Kode salah '.self::MAX_WRONG.' kali, jadi kode ini tidak berlaku lagi. Tekan Kirim Ulang OTP untuk kode baru.';

        if (RateLimiter::tooManyAttempts($wrongKey, self::MAX_WRONG)) {
            return redirect()->route('password.request')->withErrors(['otp' => $usedUp]);
        }

        $row = DB::table('password_reset_tokens')->where('email', $email)->first();
        $fresh = $row !== null && Carbon::parse($row->created_at)->addMinutes(self::CODE_MINUTES)->isFuture();

        if ($fresh && Hash::check($otp, $row->token)) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();   // a code works once
            RateLimiter::clear($wrongKey);
            $state['verified_at'] = now()->getTimestamp();
            $request->session()->put(self::SESSION_KEY, $state);

            return redirect()->route('password.request');
        }

        // Wrong, too old, or no code at all (also for emails without an account): the same answer.
        RateLimiter::hit($wrongKey, self::CODE_MINUTES * 60);
        $left = self::MAX_WRONG - RateLimiter::attempts($wrongKey);
        if ($left > 0) {
            return redirect()->route('password.request')
                ->withErrors(['otp' => "Kode salah atau sudah tidak berlaku. Sisa percobaan: {$left}."]);
        }

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('password.request')->withErrors(['otp' => $usedUp]);
    }

    /** Step 3: saves the new password, then everyone using this account must log in again. */
    public function reset(Request $request): RedirectResponse
    {
        $state = $request->session()->get(self::SESSION_KEY);
        if ($state === null) {
            return $this->noResetInProgress($request);
        }
        if (! self::stillVerified($state)) {
            return redirect()->route('password.request');   // no code yet, or time is up (show() explains)
        }

        // Same rule as sign-up and Ubah Sandi: at least 8 characters (D-08).
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi tidak boleh kosong.',
            'password.min' => 'Kata sandi minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $parent = User::query()->where('email', $state['email'])->where('role', 'parent')->first();
        if ($parent === null) {   // only if the account was removed after the code was checked
            $request->session()->forget(self::SESSION_KEY);

            return redirect()->route('login')->with('status', 'Akun tidak ditemukan.');
        }

        $parent->password = $data['password'];           // the User model hashes it
        $parent->setRememberToken(Str::random(60));        // old "Ingat sesi saya" cookies stop working
        $parent->save();

        // Log this parent out on every device, and start this browser afresh.
        DB::table('sessions')->where('user_id', $parent->user_id)->delete();
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.');
    }

    /** Keeps which email is being reset in this browser; a new mask unless one is given. */
    private function remember(Request $request, string $email, string $from, ?string $masked): void
    {
        $request->session()->put(self::SESSION_KEY, [
            'email' => $email,
            'masked' => $masked ?? self::mask($email),
            'from' => $from,                 // 'login' or 'ubah-sandi': where "Kembali" goes
            'verified_at' => null,           // set when the right code is typed
        ]);
    }

    /** The code page without a reset in progress (typed address, old tab): back to the start. */
    private function noResetInProgress(Request $request): RedirectResponse
    {
        if ($request->user()?->role === 'parent') {
            return redirect('/ubah-sandi');
        }

        return redirect()->route('login')
            ->with('status', 'Ketik email akun Anda di sini, lalu tekan "Lupa Sandi?".');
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

    /** Rate-limiter key for an email; the email itself isn't stored in the cache table. */
    private static function limiterKey(string $email): string
    {
        return sha1($email);
    }
}
