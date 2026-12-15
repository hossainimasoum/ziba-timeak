<?php

namespace App\Services;

use App\Mail\BookingStatusMail;
use App\Mail\WelcomeVerifyMail;
use App\Models\Booking;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Throwable;

class PlatformNotifier
{
    public static function sendWelcomeAndVerification(User $user): bool
    {
        $locale = in_array($user->preferred_locale, ['en', 'fa'], true) ? $user->preferred_locale : 'en';
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(48),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())]
        );

        $sent = self::dispatchMail($user->email, new WelcomeVerifyMail($user, $verificationUrl, $locale));

        self::notifyUser(
            $user,
            'welcome',
            'Welcome to ZibaTime',
            'به زیباتایم خوش آمدید',
            $sent
                ? 'A verification email has been sent to your inbox.'
                : 'Account created. Add SMTP credentials in .env to deliver emails to real inboxes.',
            $sent
                ? 'ایمیل خوش‌آمدگویی و تأیید حساب به ایمیل شما ارسال شد.'
                : 'حساب ایجاد شد. برای ارسال واقعی ایمیل، تنظیمات SMTP را در فایل .env وارد کنید.',
            route('profile.edit')
        );

        return $sent;
    }

    public static function sendBookingUpdate(Booking $booking, User $recipient, string $eventKey): void
    {
        $locale = in_array($recipient->preferred_locale, ['en', 'fa'], true) ? $recipient->preferred_locale : 'en';

        self::dispatchMail($recipient->email, new BookingStatusMail($booking, $eventKey, $locale));

        $titles = [
            'created' => ['New booking ' . $booking->booking_code, 'رزرو جدید ' . $booking->booking_code],
            'deposit_submitted' => ['Deposit submitted for ' . $booking->booking_code, 'بیعانه برای ' . $booking->booking_code . ' ثبت شد'],
            'confirmed' => ['Booking confirmed: ' . $booking->booking_code, 'نوبت شما تأیید شد: ' . $booking->booking_code],
            'completed' => ['Booking completed: ' . $booking->booking_code, 'نوبت انجام شد: ' . $booking->booking_code],
            'cancelled' => ['Booking cancelled: ' . $booking->booking_code, 'رزرو لغو شد: ' . $booking->booking_code],
        ][$eventKey] ?? ['Booking update: ' . $booking->booking_code, 'به‌روزرسانی رزرو: ' . $booking->booking_code];

        $link = $recipient->role === User::ROLE_CUSTOMER
            ? route('customer.bookings.index')
            : ($recipient->role === User::ROLE_MOBILE_STYLIST ? route('stylist.dashboard') : route('salon.dashboard'));

        self::notifyUser($recipient, 'booking_' . $eventKey, $titles[0], $titles[1], null, null, $link);
    }

    public static function notifyUser(
        User $user,
        string $type,
        string $titleEn,
        string $titleFa,
        ?string $bodyEn = null,
        ?string $bodyFa = null,
        ?string $link = null,
    ): void {
        UserNotification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title_en' => $titleEn,
            'title_fa' => $titleFa,
            'body_en' => $bodyEn,
            'body_fa' => $bodyFa,
            'link' => $link,
        ]);
    }

    public static function dispatchMail(string $to, Mailable $mailable): bool
    {
        $mailer = config('mail.default');
        $smtpUser = config('mail.mailers.smtp.username');

        // If configured for real SMTP but credentials haven't been added yet, log cleanly instead of crashing.
        if ($mailer === 'smtp' && blank($smtpUser)) {
            Log::info('SMTP credentials not configured yet; logged outgoing email instead.', [
                'to' => $to,
                'mailable' => $mailable::class,
            ]);
            return false;
        }

        try {
            Mail::to($to)->send($mailable);
            return true;
        } catch (Throwable $e) {
            Log::warning('Failed to send email via configured mailer.', [
                'to' => $to,
                'mailable' => $mailable::class,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
