<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * The Lupa Sandi email (D-61): the parent's 6-digit code and how many minutes it lasts.
 * Sent right away with send(), not queued: no queue worker runs.
 */
class PasswordOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $code,
        public int $minutes,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode OTP Ubah Kata Sandi BaliHabit',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.password_otp',
            text: 'emails.password_otp_text',
        );
    }
}
