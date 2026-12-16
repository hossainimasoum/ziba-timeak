@php $isRtl = $mailLocale === 'fa'; @endphp
<!DOCTYPE html>
<html lang="{{ $mailLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<body style="margin:0;padding:32px 16px;background:#F6F6F6;font-family:Tahoma,Arial,sans-serif;color:#0D0D0D;">
    <div style="max-width:560px;margin:0 auto;background:#FFFFFF;border:1px solid #E5E5E5;border-radius:3px;padding:32px;">
        <div style="font-size:14px;letter-spacing:0.4em;text-transform:uppercase;color:#0D0D0D;border-bottom:1px solid #EAEAEA;padding-bottom:16px;margin-bottom:24px;" dir="ltr">
            Z I B A T I M E
        </div>

        @if($isRtl)
            <h1 style="font-size:21px;font-weight:400;margin:0 0 12px;">هشدار امنیتی: تلاش ناموفق برای ورود</h1>
            <p style="font-size:14px;color:#555555;line-height:1.8;margin:0 0 18px;">
                سلام {{ $user->name }}، فردی تلاش کرد با رمز عبور نادرست وارد حساب کاربری شما در زیباتایم شود.
            </p>
            <div style="background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;padding:14px;font-size:13px;color:#333333;line-height:1.8;margin-bottom:22px;">
                <strong>زمان:</strong> <span dir="ltr">{{ $attemptedAt }}</span><br>
                <strong>آی‌پی (IP):</strong> <span dir="ltr">{{ $ipAddress }}</span><br>
                <strong>مرورگر / دستگاه:</strong> <span dir="ltr">{{ $userAgent }}</span>
            </div>
            <p style="font-size:13px;color:#555555;line-height:1.8;margin:0 0 20px;">
                اگر این تلاش توسط شما نبوده است، توصیه می‌کنیم رمز عبور خود را تغییر دهید:
            </p>
            <a href="{{ $forgotPasswordUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 26px;border-radius:3px;font-size:14px;">
                تغییر رمز عبور
            </a>
        @else
            <h1 style="font-size:21px;font-weight:400;margin:0 0 12px;">Security Alert: Failed Sign-In Attempt</h1>
            <p style="font-size:14px;color:#555555;line-height:1.7;margin:0 0 18px;">
                Hello {{ $user->name }}, there was an unsuccessful attempt to sign in to your ZibaTime account using an incorrect password.
            </p>
            <div style="background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;padding:14px;font-size:13px;color:#333333;line-height:1.7;margin-bottom:22px;">
                <strong>Time:</strong> <span dir="ltr">{{ $attemptedAt }}</span><br>
                <strong>IP Address:</strong> <span dir="ltr">{{ $ipAddress }}</span><br>
                <strong>Device / Browser:</strong> <span dir="ltr">{{ $userAgent }}</span>
            </div>
            <p style="font-size:13px;color:#555555;line-height:1.7;margin:0 0 20px;">
                If this wasn't you, we recommend resetting your password right away:
            </p>
            <a href="{{ $forgotPasswordUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 26px;border-radius:3px;font-size:14px;">
                Reset My Password
            </a>
        @endif
    </div>
</body>
</html>
