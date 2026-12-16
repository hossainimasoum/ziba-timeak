<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FailedLoginAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $ipAddress,
        public string $userAgent,
        public string $attemptedAt,
        public string $forgotPasswordUrl,
        public string $mailLocale = 'en',
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->mailLocale === 'fa'
            ? 'هشدار امنیتی زیباتایم — تلاش ناموفق برای ورود به حساب شما'
            : 'ZibaTime Security Alert — Failed Sign-In Attempt on Your Account';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.failed-login-alert',
        );
    }
}
