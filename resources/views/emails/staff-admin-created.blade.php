@php $isRtl = $mailLocale === 'fa'; @endphp
<!DOCTYPE html>
<html lang="{{ $mailLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<body style="margin:0;padding:32px 16px;background:#F6F6F6;font-family:Tahoma,Arial,sans-serif;color:#0D0D0D;">
    <div style="max-width:560px;margin:0 auto;background:#FFFFFF;border:1px solid #E5E5E5;border-radius:3px;padding:32px;">
        <div style="font-size:14px;letter-spacing:0.4em;text-transform:uppercase;color:#0D0D0D;border-bottom:1px solid #EAEAEA;padding-bottom:16px;margin-bottom:24px;" dir="ltr">
            Z I B A T I M E
        </div>

        @if($isRtl)
            <h1 style="font-size:21px;font-weight:400;margin:0 0 12px;">سلام {{ $adminUser->name }}، حساب ادمین شما فعال شد</h1>
            <p style="font-size:14px;color:#555555;line-height:1.8;margin:0 0 18px;">
                مالک پلتفرم زیباتایم برای شما دسترسی مدیریت (ادمین) ایجاد کرده است. اکنون می‌توانید سالن‌ها، گزارش‌ها و سفارش‌ها را مدیریت کنید:
            </p>
            <div style="background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;padding:14px;font-size:13px;color:#333333;line-height:1.8;margin-bottom:22px;">
                <strong>ایمیل ورود:</strong> <span dir="ltr">{{ $adminUser->email }}</span><br>
                <strong>رمز عبور اولیه:</strong> <span dir="ltr">{{ $temporaryPassword }}</span>
            </div>
            <a href="{{ $loginUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 26px;border-radius:3px;font-size:14px;">
                ورود به پنل ادمین
            </a>
        @else
            <h1 style="font-size:21px;font-weight:400;margin:0 0 12px;">Welcome {{ $adminUser->name }} — Staff Admin Access Granted</h1>
            <p style="font-size:14px;color:#555555;line-height:1.7;margin:0 0 18px;">
                The ZibaTime Platform Owner has created a Staff Administrator account for you to manage store approvals, user reports, reviews, and platform bookings:
            </p>
            <div style="background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;padding:14px;font-size:13px;color:#333333;line-height:1.7;margin-bottom:22px;">
                <strong>Email:</strong> <span dir="ltr">{{ $adminUser->email }}</span><br>
                <strong>Temporary Password:</strong> <span dir="ltr">{{ $temporaryPassword }}</span>
            </div>
            <a href="{{ $loginUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 26px;border-radius:3px;font-size:14px;">
                Sign In to Admin Panel
            </a>
        @endif
    </div>
</body>
</html>
