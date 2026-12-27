<?php

namespace App\Services;

use App\Mail\BookingStatusMail;
use App\Mail\FailedLoginAlertMail;
use App\Mail\PasswordResetMail;
use App\Mail\StaffAdminCreatedMail;
use App\Mail\WelcomeVerifyMail;
use App\Models\Booking;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class PlatformNotifier
{
    public static function isLocalUrl(string $url): bool
    {
        return (bool) preg_match('/^https?:\/\/(localhost|127\.0\.0\.1|192\.168\.|10\.|172\.(1[6-9]|2\d|3[01])\.)/i', $url);
    }

    public static function publicBaseUrl(): string
    {
        $configuredBase = rtrim((string) config('app.url', 'http://127.0.0.1:8000'), '/');

        if (! app()->runningInConsole() && request() && request()->getHost()) {
            $requestBase = rtrim(request()->getSchemeAndHttpHost(), '/');

            // If the browser actually arrived via a public domain/tunnel, always use that exact live domain.
            if (! self::isLocalUrl($requestBase)) {
                return $requestBase;
            }

            // Browser is on localhost/LAN: use configured public APP_URL if set, otherwise use the browser's exact local host.
            return self::isLocalUrl($configuredBase) ? $requestBase : $configuredBase;
        }

        return $configuredBase;
    }

    public static function generateVerificationCode(User $user): string
    {
        if (filled($user->otp_code)) {
            return (string) $user->otp_code;
        }

        $hmac = hash_hmac('sha256', "otp|{$user->id}|{$user->getEmailForVerification()}", (string) config('app.key'));
        $num = hexdec(substr($hmac, 0, 8)) % 900000 + 100000;

        return (string) $num;
    }

    public static function generateVerificationToken(User $user, int $expires): string
    {
        return hash_hmac(
            'sha256',
            "verify|{$user->id}|{$user->getEmailForVerification()}|{$expires}",
            (string) config('app.key')
        );
    }

    public static function buildVerificationUrl(User $user): string
    {
        $expires = now()->addHours(48)->getTimestamp();
        $hash = sha1($user->getEmailForVerification());
        $token = self::generateVerificationToken($user, $expires);
        $base = self::publicBaseUrl();

        return "{$base}/email/verify/{$user->id}/{$hash}?expires={$expires}&token={$token}";
    }

    public static function buildPasswordResetUrl(User $user, string $token): string
    {
        $base = self::publicBaseUrl();
        $email = urlencode($user->getEmailForPasswordReset());

        return "{$base}/reset-password/{$token}?email={$email}";
    }

    public static function notifyWelcomeInApp(User $user): void
    {
        $welcomeLink = match ($user->role) {
            User::ROLE_SALON_OWNER => route('salon.dashboard'),
            User::ROLE_MOBILE_STYLIST => route('stylist.dashboard'),
            User::ROLE_ADMIN, User::ROLE_PLATFORM_OWNER => route('admin.dashboard'),
            default => route('salons.index'),
        };

        self::notifyUser(
            $user,
            'welcome',
            'Welcome to Nobatino',
            'به نوبتینو خوش آمدید',
            'Your account is active and ready to use.',
            'حساب کاربری شما با موفقیت ایجاد شد و آماده استفاده است.',
            $welcomeLink
        );
    }

    public static function sendWelcomeAndVerification(User $user): bool
    {
        $locale = in_array($user->preferred_locale, ['en', 'fa'], true) ? $user->preferred_locale : 'en';
        $verificationUrl = self::buildVerificationUrl($user);

        if (blank($user->otp_code)) {
            $user->forceFill([
                'otp_code' => (string) random_int(100000, 999999),
                'otp_sent_at' => now(),
            ])->save();
        }

        $verificationCode = (string) $user->otp_code;

        $sent = self::dispatchMail(
            $user->email,
            new WelcomeVerifyMail($user, $verificationUrl, $locale, $verificationCode)
        );

        $welcomeLink = match ($user->role) {
            User::ROLE_SALON_OWNER => route('salon.dashboard'),
            User::ROLE_MOBILE_STYLIST => route('stylist.dashboard'),
            User::ROLE_ADMIN, User::ROLE_PLATFORM_OWNER => route('admin.dashboard'),
            default => route('salons.index'),
        };

        self::notifyUser(
            $user,
            'welcome',
            'Welcome to Nobatino',
            'به نوبتینو خوش آمدید',
            $sent
                ? 'A verification email has been sent to your inbox.'
                : 'Account created. Add SMTP credentials in .env to deliver emails to real inboxes.',
            $sent
                ? 'ایمیل خوش‌آمدگویی و تأیید حساب به ایمیل شما ارسال شد.'
                : 'حساب ایجاد شد. برای ارسال واقعی ایمیل، تنظیمات SMTP را در فایل .env وارد کنید.',
            $welcomeLink
        );

        return $sent;
    }

    public static function sendFailedLoginAlert(User $user, string $ipAddress, string $userAgent): bool
    {
        $locale = in_array($user->preferred_locale, ['en', 'fa'], true) ? $user->preferred_locale : app()->getLocale();
        $locale = in_array($locale, ['en', 'fa'], true) ? $locale : 'en';

        $attemptedAt = now()->format('Y-m-d H:i:s') . ' UTC';
        $forgotUrl = self::publicBaseUrl() . '/forgot-password';

        $sent = self::dispatchMail(
            $user->email,
            new FailedLoginAlertMail($user, $ipAddress ?: 'Unknown', $userAgent ?: 'Unknown Browser', $attemptedAt, $forgotUrl, $locale)
        );

        self::notifyUser(
            $user,
            'security_failed_login',
            'Failed sign-in attempt detected',
            'تلاش ناموفق برای ورود به حساب شما ثبت شد',
            "IP: {$ipAddress} at {$attemptedAt}",
            "آی‌پی: {$ipAddress} در زمان {$attemptedAt}",
            route('profile.edit')
        );

        return $sent;
    }

    public static function sendPasswordReset(User $user, string $token): bool
    {
        $locale = in_array(app()->getLocale(), ['en', 'fa'], true)
            ? app()->getLocale()
            : ($user->preferred_locale ?: 'en');
        $resetUrl = self::buildPasswordResetUrl($user, $token);

        return self::dispatchMail(
            $user->email,
            new PasswordResetMail($user, $resetUrl, $locale)
        );
    }

    public static function sendStaffAdminInvite(User $adminUser, string $temporaryPassword): bool
    {
        $locale = in_array(app()->getLocale(), ['en', 'fa'], true) ? app()->getLocale() : 'en';
        $loginUrl = self::publicBaseUrl() . '/login';

        $sent = self::dispatchMail(
            $adminUser->email,
            new StaffAdminCreatedMail($adminUser, $temporaryPassword, $loginUrl, $locale)
        );

        self::notifyUser(
            $adminUser,
            'staff_admin_created',
            'Staff Admin permissions granted',
            'دسترسی ادمین برای شما فعال شد',
            'You can now manage store approvals, bookings, and reports.',
            'اکنون می‌توانید تأیید سالن‌ها، سفارش‌ها و گزارش‌ها را مدیریت کنید.',
            route('admin.dashboard')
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
            'deposit_rejected' => ['Deposit receipt rejected for ' . $booking->booking_code, 'فیش بیعانه رزرو ' . $booking->booking_code . ' رد شد'],
            'confirmed' => ['Booking confirmed: ' . $booking->booking_code, 'نوبت شما تأیید شد: ' . $booking->booking_code],
            'completed' => ['Booking completed: ' . $booking->booking_code, 'نوبت انجام شد: ' . $booking->booking_code],
            'cancelled' => ['Booking cancelled: ' . $booking->booking_code, 'رزرو لغو شد: ' . $booking->booking_code],
        ][$eventKey] ?? ['Booking update: ' . $booking->booking_code, 'به‌روزرسانی رزرو: ' . $booking->booking_code];

        $link = $recipient->role === User::ROLE_CUSTOMER
            ? route('customer.bookings.index') . '#booking-' . $booking->id
            : ($recipient->role === User::ROLE_MOBILE_STYLIST
                ? route('stylist.dashboard') . '?tab=requests#booking-' . $booking->id
                : route('salon.dashboard') . '?tab=appointments#booking-' . $booking->id);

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
