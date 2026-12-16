<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StaffAdminCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $adminUser,
        public string $temporaryPassword,
        public string $loginUrl,
        public string $mailLocale = 'en',
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->mailLocale === 'fa'
            ? 'دسترسی مدیریت (ادمین) در زیباتایم برای شما ایجاد شد'
            : 'Your ZibaTime Staff Admin Account Has Been Created';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.staff-admin-created',
        );
    }
}
