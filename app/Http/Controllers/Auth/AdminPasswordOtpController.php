<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Admin "Lupa Sandi" (D-72): the parent flow (PasswordOtpController, D-61) for admins.
 * - Started from Masuk Admin with the email typed there; nobody is logged in.
 * - A code only goes to an email on the ADMIN_EMAILS list with role admin (Johnny's
 *   admin rule, config/admin_access.php). Other emails see the same page, get nothing.
 * - The new password needs at least 12 characters, like Profil Admin (D-53).
 * - Its own session key and limiter keys, so it never mixes with a parent reset.
 */
class AdminPasswordOtpController extends PasswordOtpController
{
    protected const SESSION_KEY = 'admin_password_otp';

    protected const LIMITER_PREFIX = 'admin-password-otp';

    private const MIN_PASSWORD_LENGTH = 12;

    protected function account(string $email): ?User
    {
        if (! in_array($email, config('admin_access.allowed_emails', []), true)) {
            return null;
        }

        return User::query()->where('email', $email)->where('role', 'admin')->first();
    }

    /** Admins always type their email on Masuk Admin. */
    protected function loggedInEmail(Request $request): ?string
    {
        return null;
    }

    protected function passwordRules(): array
    {
        return ['required', 'string', 'min:'.self::MIN_PASSWORD_LENGTH, 'confirmed'];
    }

    protected function passwordMessages(): array
    {
        return [
            'password.required' => 'Kata sandi tidak boleh kosong.',
            'password.min' => 'Kata sandi admin minimal harus '.self::MIN_PASSWORD_LENGTH.' karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }

    protected function pageView(): string
    {
        return 'admin.lupa_sandi_admin';
    }

    protected function codePageRoute(): string
    {
        return 'admin.password.request';
    }

    protected function loginRoute(): string
    {
        return 'admin.login';
    }

    protected function backUrl(string $from): string
    {
        return route('admin.login');
    }

    protected function noResetInProgress(Request $request): RedirectResponse
    {
        return redirect()->route('admin.login')
            ->with('status', 'Ketik email admin Anda di sini, lalu tekan "Lupa Sandi?".');
    }
}
