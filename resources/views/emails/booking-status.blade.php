@php $isRtl = $mailLocale === 'fa'; @endphp
<!DOCTYPE html>
<html lang="{{ $mailLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<body style="margin:0;padding:32px 16px;background:#F6F6F6;font-family:Tahoma,Arial,sans-serif;color:#0D0D0D;">
    <div style="max-width:560px;margin:0 auto;background:#FFFFFF;border:1px solid #E5E5E5;border-radius:3px;padding:32px;">
        <div style="font-size:14px;letter-spacing:0.4em;text-transform:uppercase;color:#0D0D0D;border-bottom:1px solid #EAEAEA;padding-bottom:16px;margin-bottom:24px;" dir="ltr">
            Z I B A T I M E
        </div>

        <h1 style="font-size:20px;font-weight:400;margin:0 0 12px;">
            {{ $isRtl ? 'به‌روزرسانی وضعیت رزرو' : 'Appointment Status Update' }}
        </h1>
        <p style="font-size:14px;color:#555555;line-height:1.7;margin:0 0 18px;">
            @if($isRtl)
                کد رزرو: <strong dir="ltr">{{ $booking->booking_code }}</strong><br>
                ارائه‌دهنده: {{ $booking->bookable?->displayName() }}<br>
                زمان مراجعه: <span dir="ltr">{{ $booking->appointment_at->format('Y-m-d H:i') }}</span><br>
                وضعیت فعلی: {{ $booking->status }}
            @else
                Booking Code: <strong dir="ltr">{{ $booking->booking_code }}</strong><br>
                Provider: {{ $booking->bookable?->displayName() }}<br>
                Appointment: <span dir="ltr">{{ $booking->appointment_at->format('Y-m-d H:i') }}</span><br>
                Current Status: {{ $booking->status }}
            @endif
        </p>
        @if($booking->provider_note)
            <div style="background:#FAFAFA;border:1px solid #EAEAEA;padding:12px;font-size:13px;color:#333333;border-radius:3px;">
                {{ $booking->provider_note }}
            </div>
        @endif
    </div>
</body>
</html>
