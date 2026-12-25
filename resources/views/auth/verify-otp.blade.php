@extends('layouts.app')

@section('title', __('app.verify_otp_title'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'fa';
@endphp
<section class="auth pg">
    <div class="auth-vis">
        <span class="deco">
            <svg class="ic" width="240" height="240" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 7l9 6 9-6"/>
            </svg>
        </span>
        <div class="q">{{ __('app.auth_visual_quote_1') }}<br>{{ __('app.auth_visual_quote_2') }}</div>
    </div>

    <div class="auth-box">
        <a href="{{ route('home') }}" class="logo" style="margin-bottom:20px"><img src="/images/nobatino-logo.svg" alt="{{ __('app.brand_name') }}">{{ __('app.brand_name') }}</a>
        <h1>{{ __('app.verify_otp_title') }}</h1>
        <p class="mute sm" style="margin-bottom:18px">
            {{ __('app.verify_otp_subtitle', ['email' => $user->email]) }}
        </p>

        @if($isLocked)
            <div class="row" style="border-color:var(--bad);margin-bottom:16px">
                <span class="tag bad">!</span>
                <span class="sm grow" style="color:var(--bad)">{{ __('app.otp_try_later_popup') }}</span>
            </div>
        @endif

        <!-- 1. Verify via Emailed 6-Digit OTP -->
        <form method="POST" action="{{ route('verification.otp') }}">
            @csrf
            <label class="l">{{ __('app.enter_otp_label') }}</label>
            <input type="text" name="otp" maxlength="6" inputmode="numeric" required autofocus dir="ltr"
                   class="inp" placeholder="• • • • • •"
                   style="font-size:22px;letter-spacing:8px;text-align:center;font-weight:700"
                   @disabled($isLocked)>

            @if($attemptsUsed > 0 && ! $isLocked)
                <div class="sm" style="color:var(--warn);margin-top:6px">
                    {{ $isRtl ? "تعداد تلاش اشتباه: {$attemptsUsed} از ۵" : "Wrong attempts: {$attemptsUsed} of 5" }}
                </div>
            @endif

            <div style="height:14px"></div>
            <button type="submit" class="btn block tap" @disabled($isLocked)>{{ __('app.verify_otp_btn') }}</button>
        </form>

        <div class="hr" style="margin:18px 0"></div>

        <!-- 2. Verify Directly by Clicking Link Inside Email Inbox -->
        <form method="POST" action="{{ route('verification.check_email') }}" style="margin-bottom:10px">
            @csrf
            <button type="submit" class="btn alt block tap">
                {{ __('app.verified_by_email_btn') }}
            </button>
        </form>

        <!-- 3. Request New OTP (2-Minute Cooldown) -->
        <form method="POST" action="{{ route('verification.resend_otp') }}">
            @csrf
            <button type="submit" id="resendOtpBtn" class="btn ghost block tap" @if($cooldownSeconds > 0 || $isLocked) disabled @endif>
                <span id="resendOtpLabel">
                    @if($cooldownSeconds > 0)
                        {{ __('app.request_new_otp_btn') }} (<span id="resendCooldown">{{ $cooldownSeconds }}</span>s)
                    @else
                        {{ __('app.request_new_otp_btn') }}
                    @endif
                </span>
            </button>
        </form>

        <div class="hr" style="margin:18px 0"></div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="mute sm lnk">{{ __('app.nav_logout') }}</button>
        </form>
    </div>
</section>

<script>
(function () {
    var rem = {{ (int) $cooldownSeconds }};
    var locked = {{ $isLocked ? 'true' : 'false' }};
    var btn = document.getElementById('resendOtpBtn');
    var lbl = document.getElementById('resendOtpLabel');
    var baseTxt = @json(__('app.request_new_otp_btn'));
    if (!btn || !lbl || locked || rem <= 0) return;

    function fmtTime(s) {
        var m = String(Math.floor(s / 60)).padStart(2, '0');
        var sec = String(s % 60).padStart(2, '0');
        return m + ':' + sec;
    }

    lbl.textContent = baseTxt + ' (' + fmtTime(rem) + ')';
    var iv = setInterval(function () {
        rem--;
        if (rem <= 0) {
            clearInterval(iv);
            btn.disabled = false;
            lbl.textContent = baseTxt;
            return;
        }
        lbl.textContent = baseTxt + ' (' + fmtTime(rem) + ')';
    }, 1000);
})();
</script>
@endsection
