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
                حساب کاربری شما در زیباتایم ایجاد شد. برای تأیید ایمیل، روی دکمه زیر کلیک کنید (در همان دستگاه یا شبکه وای‌فای) یا کد ۶ رقمی زیر را در صفحه پروفایل وارد نمایید:
            </p>
            <a href="{{ $verificationUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 28px;border-radius:3px;font-size:14px;">
                تأیید آدرس ایمیل
            </a>
            <div style="margin-top:16px;padding:10px 12px;background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;font-size:11.5px;color:#555555;line-height:1.7;">
                لینک مستقیم (در صورت باز نشدن دکمه، در مرورگر کپی کنید):<br>
                <span dir="ltr" style="display:inline-block;margin-top:4px;word-break:break-all;color:#0D0D0D;font-family:Consolas,monospace;">{{ $verificationUrl }}</span>
            </div>
            @if($verificationCode)
                <div style="margin-top:24px;padding:14px;background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;">
                    <div style="font-size:12px;color:#666666;margin-bottom:4px;">کد تأیید ۶ رقمی (قابل استفاده در صفحه پروفایل):</div>
                    <div style="font-size:22px;letter-spacing:0.3em;font-weight:700;color:#0D0D0D;" dir="ltr">{{ $verificationCode }}</div>
                </div>
            @endif
        @else
            <h1 style="font-size:22px;font-weight:400;margin:0 0 12px;">Welcome to ZibaTime, {{ $user->name }}</h1>
            <p style="font-size:14px;color:#555555;line-height:1.7;margin:0 0 24px;">
                Your account has been created successfully. Click the button below (from your PC browser or a phone on the same Wi-Fi) to approve your email, or enter the 6-digit verification code on your Profile page:
            </p>
            <a href="{{ $verificationUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 28px;border-radius:3px;font-size:14px;">
                Verify Email Address
            </a>
            <div style="margin-top:16px;padding:10px 12px;background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;font-size:11.5px;color:#555555;line-height:1.6;">
                Direct link (copy &amp; paste into your browser if the button doesn't open):<br>
                <span dir="ltr" style="display:inline-block;margin-top:4px;word-break:break-all;color:#0D0D0D;font-family:Consolas,monospace;">{{ $verificationUrl }}</span>
            </div>
            @if($verificationCode)
                <div style="margin-top:24px;padding:14px;background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;">
                    <div style="font-size:12px;color:#666666;margin-bottom:4px;">6-Digit Verification Code (enter on Profile page if opening email on another network):</div>
                    <div style="font-size:22px;letter-spacing:0.3em;font-weight:700;color:#0D0D0D;" dir="ltr">{{ $verificationCode }}</div>
                </div>
            @endif
        @endif
    </div>
</body>
</html>
