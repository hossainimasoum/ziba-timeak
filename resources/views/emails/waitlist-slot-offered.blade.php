@php
    $isRtl = $mailLocale === 'fa';
    $providerName = $entry->bookable?->displayName() ?? '';
    $serviceName = $entry->service?->displayName() ?? '';
    $slotTime = $entry->appointment_at->format('Y-m-d H:i');
    $expiresAt = $entry->offer_expires_at?->format('Y-m-d H:i') ?? '';
    $holdHours = \App\Services\WaitlistService::offerHoldHours();
@endphp
<!DOCTYPE html>
<html lang="{{ $mailLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<body style="margin:0;padding:32px 16px;background:#F6F6F6;font-family:Tahoma,Arial,sans-serif;color:#0D0D0D;">
    <div style="max-width:560px;margin:0 auto;background:#FFFFFF;border:1px solid #E5E5E5;border-radius:3px;padding:32px;">
        <div style="font-size:14px;letter-spacing:0.4em;text-transform:uppercase;color:#0D0D0D;border-bottom:1px solid #EAEAEA;padding-bottom:16px;margin-bottom:24px;" dir="ltr">
            N O B A T I N O
        </div>

        @if($isRtl)
            <h1 style="font-size:21px;font-weight:600;margin:0 0 12px;">نوبت لیست انتظار شما آزاد شد!</h1>
            <p style="font-size:14px;color:#555555;line-height:1.8;margin:0 0 18px;">
                سلام {{ $entry->customer?->name }}، یک نوبت در <strong>{{ $providerName }}</strong> برای خدمت <strong>{{ $serviceName }}</strong> آزاد شده و پیش‌نویس آن در پروفایل شما قرار گرفته است. لطفاً ظرف <strong>{{ $holdHours }} ساعت</strong> وارد پروفایل خود شوید و تصویر رسید پرداخت بیعانه را بارگذاری کنید.
            </p>
            <div style="background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;padding:14px;font-size:13px;color:#333333;line-height:1.9;margin-bottom:22px;">
                <strong>زمان نوبت:</strong> <span dir="ltr">{{ $slotTime }}</span><br>
                <strong>مهلت بارگذاری رسید بیعانه ({{ $holdHours }} ساعت):</strong> <span dir="ltr">{{ $expiresAt }}</span>
            </div>
            <a href="{{ $claimUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 26px;border-radius:3px;font-size:14px;">
                ورود به پروفایل و بارگذاری رسید بیعانه
            </a>
            <div style="margin-top:16px;padding:10px 12px;background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;font-size:11.5px;color:#555555;line-height:1.7;">
                لینک مستقیم:<br>
                <span dir="ltr" style="display:inline-block;margin-top:4px;word-break:break-all;color:#0D0D0D;font-family:Consolas,monospace;">{{ $claimUrl }}</span>
            </div>
            <p style="font-size:12px;color:#888888;margin:18px 0 0;line-height:1.7;">
                اگر تا {{ $holdHours }} ساعت رسید بیعانه بارگذاری نشود، این نوبت به‌صورت خودکار به نفر بعدی در لیست انتظار پیشنهاد خواهد شد.
            </p>
        @else
            <h1 style="font-size:21px;font-weight:600;margin:0 0 12px;">A Waitlist Spot Is Now Free for You!</h1>
            <p style="font-size:14px;color:#555555;line-height:1.7;margin:0 0 18px;">
                Hello {{ $entry->customer?->name }}, a spot at <strong>{{ $providerName }}</strong> ({{ $serviceName }}) just opened up and a draft reservation is waiting in your profile. Please log in within <strong>{{ $holdHours }} hours</strong> and upload your advance payment receipt photo to reserve it.
            </p>
            <div style="background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;padding:14px;font-size:13px;color:#333333;line-height:1.8;margin-bottom:22px;">
                <strong>Appointment Slot:</strong> <span dir="ltr">{{ $slotTime }}</span><br>
                <strong>Offer Valid For {{ $holdHours }} Hours (Until):</strong> <span dir="ltr">{{ $expiresAt }}</span>
            </div>
            <a href="{{ $claimUrl }}" style="display:inline-block;background:#0D0D0D;color:#FFFFFF;text-decoration:none;padding:12px 26px;border-radius:3px;font-size:14px;">
                Log In &amp; Upload Advance Receipt
            </a>
            <div style="margin-top:16px;padding:10px 12px;background:#FAFAFA;border:1px solid #E5E5E5;border-radius:3px;font-size:11.5px;color:#555555;line-height:1.6;">
                Direct link:<br>
                <span dir="ltr" style="display:inline-block;margin-top:4px;word-break:break-all;color:#0D0D0D;font-family:Consolas,monospace;">{{ $claimUrl }}</span>
            </div>
            <p style="font-size:12px;color:#888888;margin:18px 0 0;line-height:1.6;">
                If you do not upload your advance payment proof within {{ $holdHours }} hours, this spot will automatically move to the next person on the waitlist.
            </p>
        @endif
    </div>
</body>
</html>
