<?php

namespace App\Mail;

use App\Models\BookingWaitlist;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WaitlistSlotOfferedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public BookingWaitlist $entry,
        public string $claimUrl,
        public string $mailLocale = 'en',
    ) {}

    public function envelope(): Envelope
    {
        $slot = $this->entry->appointment_at->format('Y-m-d H:i');
        $subject = $this->mailLocale === 'fa'
            ? "نوبت آزاد شد ({$slot}) — لیست انتظار نوبتینو"
            : "Your Waitlist Slot Opened ({$slot}) — Nobatino";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.waitlist-slot-offered');
    }
}
