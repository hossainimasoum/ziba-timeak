<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking,
        public string $eventKey,
        public string $mailLocale = 'en',
    ) {}

    public function envelope(): Envelope
    {
        $code = $this->booking->booking_code;
        $subject = $this->mailLocale === 'fa'
            ? "به‌روزرسانی رزرو {$code} — زیباتایم"
            : "Booking Update {$code} — ZibaTime";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-status',
        );
    }
}
