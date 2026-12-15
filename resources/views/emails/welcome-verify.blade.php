@php $isRtl = $mailLocale === 'fa'; @endphp
<!DOCTYPE html>
<html lang="{{ $mailLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<body style="margin:0;padding:32px 16px;background:#F6F6F6;font-family:Tahoma,Arial,sans-serif;color:#0D0D0D;">
    <div style="max-width:560px;margin:0 auto;background:#FFFFFF;border:1px solid #E5E5E5;border-radius:3px;padding:32px;">
        <div style="font-size:14px;letter-spacing:0.4em;text-transform:uppercase;color:#0D0D0D;border-bottom:1px solid #EAEAEA;padding-bottom:16px;margin-bottom:24px;" dir="ltr">
            Z I B A T I M E
        </div>

        @if($isRtl)
            <h1 style="font-size:22px;font-weight:400;margin:0 0 12px;">سلام {{ $user->name }}، خوش آمدید!</h1>
            <p style="font-size:14px;color:#555555;line-height:1.8;margin:0 0 24px;">
                حساب کاربری شما در پلتفرم نوبت‌دهی زیباتایم با موفقیت ایجاد شد. برای تأیید ایمیل و فعال‌سازی کامل حساب، لطفاً روی دکمه زیر کلیک کنید:
            </p>
            <a href="{{ $verificationUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 28px;border-radius:3px;font-size:14px;">
                تأیید آدرس ایمیل
            </a>
            <p style="font-size:12px;color:#888888;margin:24px 0 0;">
                این لینک تا ۴۸ ساعت معتبر است.
            </p>
        @else
            <h1 style="font-size:22px;font-weight:400;margin:0 0 12px;">Welcome to ZibaTime, {{ $user->name }}</h1>
            <p style="font-size:14px;color:#555555;line-height:1.7;margin:0 0 24px;">
                Your account has been created successfully. Please confirm your email address by clicking the button below:
            </p>
            <a href="{{ $verificationUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 28px;border-radius:3px;font-size:14px;">
                Verify Email Address
            </a>
            <p style="font-size:12px;color:#888888;margin:24px 0 0;">
                This verification link expires in 48 hours.
            </p>
        @endif
    </div>
</body>
</html>
