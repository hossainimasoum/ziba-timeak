@extends('layouts.app')

@section('title', app()->getLocale() === 'fa' ? 'درگاه پرداخت آزمایشی (سندباکس)' : 'Payment Gateway Sandbox')

@section('content')
@php
    $isRtl = app()->getLocale() === 'fa';
@endphp

<div class="pwrap" style="padding-top:26px;max-width:560px">
    <div class="card pad" style="padding:26px;border-color:rgba(205,176,137,.45)">
        <!-- Shaparak-Style Sandbox Header -->
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px;padding-bottom:14px;border-bottom:1px solid var(--line)">
            <div style="display:flex;align-items:center;gap:10px">
                <img src="/images/nobatino-logo.svg" alt="Nobatino" style="width:36px;height:36px;border-radius:10px">
                <div>
                    <div class="b" style="font-size:15px">{{ $merchantTitle ?? ($isRtl ? 'درگاه پرداخت اینترنتی شاپرک (سندباکس)' : 'Shaparak Online Payment Gateway (Sandbox)') }}</div>
                    <div class="mute sm">{{ $merchantSubtitle ?? ($isRtl ? 'پذیرنده: سامانه نوبتینو' : 'Merchant: Nobatino Platform') }}</div>
                </div>
            </div>
            <span class="tag" style="border-color:var(--acc);color:var(--acc);font-weight:700">SANDBOX</span>
        </div>

        <!-- Amount & Order Summary Card -->
        <div class="cardm" style="margin-bottom:20px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <div class="sm" style="opacity:.82">{{ ($mode ?? 'booking') === 'subscription' ? ($isRtl ? 'مبلغ اشتراک پرو (پرداخت به شرکت نوبتینو)' : 'Pro Subscription Fee (Pay to Nobatino Co.)') : ($isRtl ? 'مبلغ قابل پرداخت (بیعانه)' : 'Advance Payment Due') }}</div>
                    <div class="big" style="font-size:28px;font-weight:600;margin-top:4px">
                        {{ number_format((float) $amount) }} {{ __('app.currency') }}
                    </div>
                </div>
                <div style="text-align:end">
                    <div class="sm" style="opacity:.82">{{ $isRtl ? 'زمان باقی‌مانده' : 'Time Left' }}</div>
                    <div id="sbxTimer" class="b" dir="ltr" style="font-size:18px;margin-top:4px;color:var(--acc)">10:00</div>
                </div>
            </div>
            <div class="hr" style="margin:12px 0;opacity:.25"></div>
            <div class="sm" style="display:flex;justify-content:space-between;gap:10px;opacity:.92">
                <span>{{ $providerName }} — {{ $serviceName }}</span>
                <span dir="ltr">{{ $slotTime }}</span>
            </div>
            <div class="sm" style="display:flex;justify-content:space-between;gap:10px;opacity:.75;margin-top:4px">
                <span>{{ $isRtl ? 'کد سفارش:' : 'Order Code:' }} <b dir="ltr">{{ $referenceLabel }}</b></span>
                <span>{{ $isRtl ? 'مبلغ کل:' : 'Total:' }} {{ number_format((float) $totalPrice) }} {{ __('app.currency') }}</span>
            </div>
            @if(($mode ?? '') === 'subscription' && ! empty($planMeta))
                <div class="hr" style="margin:12px 0;opacity:.2"></div>
                <div class="sm" style="display:flex;flex-direction:column;gap:4px;opacity:.95">
                    @foreach(($isRtl ? $planMeta['benefits_fa'] : $planMeta['benefits_en']) as $benefit)
                        <div>✓ {{ $benefit }}</div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Sandbox Notice -->
        <div class="row" style="margin-bottom:18px;border-color:rgba(134,201,168,.35);background:rgba(134,201,168,.06)">
            <span class="tag ok">✓</span>
            <div class="sm mute grow">
                {{ $isRtl
                    ? 'این یک درگاه پرداخت آزمایشی (سندباکس) است و هیچ مبلغ واقعی از کارت شما کسر نمی‌شود. اطلاعات کارت تست از پیش پر شده است.'
                    : 'This is a simulated payment sandbox — no real money will be charged. Test card details are pre-filled for instant verification.' }}
            </div>
        </div>

        <!-- Sandbox Card Payment Form -->
        <form method="POST" action="{{ $submitUrl }}" id="sandboxPayForm">
            @csrf
            <input type="hidden" name="action" id="sbxAction" value="pay">

            <label class="l">{{ $isRtl ? 'شماره کارت (۱۶ رقم تست)' : 'Card Number (16-digit test card)' }}</label>
            <input type="text" name="card_number" value="6037-9971-0000-1234" required dir="ltr" class="inp" style="letter-spacing:2px;text-align:center;font-weight:600">

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="l">CVV2</label>
                    <input type="text" name="cvv2" value="482" required dir="ltr" maxlength="4" class="inp" style="text-align:center">
                </div>
                <div>
                    <label class="l">{{ $isRtl ? 'ماه انقضا' : 'Exp Month' }}</label>
                    <input type="text" name="exp_month" value="08" required dir="ltr" maxlength="2" class="inp" style="text-align:center">
                </div>
                <div>
                    <label class="l">{{ $isRtl ? 'سال انقضا' : 'Exp Year' }}</label>
                    <input type="text" name="exp_year" value="07" required dir="ltr" maxlength="2" class="inp" style="text-align:center">
                </div>
            </div>

            <label class="l">{{ $isRtl ? 'رمز دوم پویا (OTP)' : 'Dynamic 2nd Password (OTP)' }}</label>
            <div style="display:flex;gap:8px;align-items:center">
                <input type="text" name="otp_code" id="sbxOtpInput" value="{{ $sandboxOtp }}" required dir="ltr" class="inp grow" style="text-align:center;letter-spacing:3px;font-weight:600">
                <button type="button" onclick="fillSandboxOtp()" class="btn alt s tap" style="white-space:nowrap">
                    {{ $isRtl ? 'دریافت رمز پویا' : 'Get Test OTP' }}
                </button>
            </div>
            <div id="sbxOtpHint" class="sm mute" style="margin-top:6px">
                {{ $isRtl ? 'رمز پویا آزمایشی:' : 'Sandbox OTP code:' }}
                <strong dir="ltr" style="color:var(--acc);letter-spacing:2px">{{ $sandboxOtp }}</strong>
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:22px">
                <button type="submit" onclick="document.getElementById('sbxAction').value='pay'" class="btn grow tap" style="min-width:200px">
                    {{ $isRtl ? 'پرداخت موفق (تأیید سندباکس)' : 'Pay Now (Approve Sandbox)' }}
                </button>
                <button type="submit" formnovalidate onclick="document.getElementById('sbxAction').value='fail'" class="btn ghost tap" style="color:var(--bad);border-color:rgba(232,131,127,.45)">
                    {{ $isRtl ? 'انصراف از پرداخت' : 'Cancel Payment' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var sec = 600;
    var el = document.getElementById('sbxTimer');
    setInterval(function () {
        if (!el || sec <= 0) return;
        sec--;
        var m = String(Math.floor(sec / 60)).padStart(2, '0');
        var s = String(sec % 60).padStart(2, '0');
        el.textContent = m + ':' + s;
    }, 1000);

    window.fillSandboxOtp = function () {
        var inp = document.getElementById('sbxOtpInput');
        if (inp) inp.value = @json($sandboxOtp);
        var hint = document.getElementById('sbxOtpHint');
        if (hint) hint.style.color = 'var(--ok)';
    };
})();
</script>
@endsection
