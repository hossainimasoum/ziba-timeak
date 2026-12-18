@php $isRtl = $mailLocale === 'fa'; @endphp
<!DOCTYPE html>
<html lang="{{ $mailLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<body style="margin:0;padding:32px 16px;background:#F6F6F6;font-family:Tahoma,Arial,sans-serif;color:#0D0D0D;">
    <div style="max-width:560px;margin:0 auto;background:#FFFFFF;border:1px solid #E5E5E5;border-radius:3px;padding:32px;">
        <div style="font-size:14px;letter-spacing:0.4em;text-transform:uppercase;color:#0D0D0D;border-bottom:1px solid #EAEAEA;padding-bottom:16px;margin-bottom:24px;" dir="ltr">
            N O B A T I N O
        </div>

        @if($isRtl)
            <h1 style="font-size:21px;font-weight:400;margin:0 0 12px;">درخواست تغییر رمز عبور</h1>
            <p style="font-size:14px;color:#555555;line-height:1.8;margin:0 0 24px;">
                سلام {{ $user->name }}، این ایمیل به دلیل ثبت درخواست بازیابی رمز عبور برای حساب شما ارسال شده است. برای تنظیم رمز عبور جدید روی دکمه زیر کلیک کنید:
            </p>
            <a href="{{ $resetUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 28px;border-radius:3px;font-size:14px;">
                تنظیم رمز عبور جدید
            </a>
            <div style="margin-top:20px;padding:12px;background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;font-size:12px;color:#555555;line-height:1.7;">
                اگر دکمه بالا به دلیل فیلترینگ یا تغییر شبکه باز نشد، لینک مستقیم زیر را کپی کرده و در همان مرورگری که سایت در آن باز است وارد کنید:<br>
                <span dir="ltr" style="display:inline-block;margin-top:6px;word-break:break-all;color:#0D0D0D;font-family:Consolas,monospace;">{{ $resetUrl }}</span>
            </div>
            <p style="font-size:12px;color:#888888;margin:20px 0 0;line-height:1.7;">
                این لینک تا ۶۰ دقیقه معتبر است. اگر شما این درخواست را ثبت نکرده‌اید، نیازی به انجام کاری نیست.
            </p>
        @else
            <h1 style="font-size:21px;font-weight:400;margin:0 0 12px;">Reset Your Password</h1>
            <p style="font-size:14px;color:#555555;line-height:1.7;margin:0 0 24px;">
                Hello {{ $user->name }}, you are receiving this email because we received a password reset request for your Nobatino account. Click the button below to choose a new password:
            </p>
            <a href="{{ $resetUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 28px;border-radius:3px;font-size:14px;">
                Set New Password
            </a>
            <div style="margin-top:20px;padding:12px;background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;font-size:12px;color:#555555;line-height:1.6;">
                If the button above does not open (for example due to VPN / network filtering), copy and paste this direct link into the browser where Nobatino is running:<br>
                <span dir="ltr" style="display:inline-block;margin-top:6px;word-break:break-all;color:#0D0D0D;font-family:Consolas,monospace;">{{ $resetUrl }}</span>
            </div>
            <p style="font-size:12px;color:#888888;margin:20px 0 0;line-height:1.6;">
                This password reset link will expire in 60 minutes. If you did not request a password reset, no further action is required.
            </p>
        @endif
    </div>
</body>
</html>
