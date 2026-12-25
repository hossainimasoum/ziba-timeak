@extends('layouts.app')

@section('title', __('app.nav_profile_short'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'fa';
    $initial = mb_substr(trim($user->name), 0, 1) ?: '؟';
    $refundedCredit = $refundedCredit ?? 0;
    $recentNotifications = $recentNotifications ?? collect();
    $offeredWaitlist = $offeredWaitlist ?? collect();
    $inAppVerificationCode = $inAppVerificationCode ?? null;
@endphp

<div class="pwrap" style="padding-top:24px">
    <div class="hdr">
        <h1>{{ __('app.nav_profile_short') }}</h1>
        <div class="acts">
            @if($user->hasVerifiedEmail())
                <span class="tag ok">{{ __('app.email_verified_badge') }}</span>
            @endif
            <a href="{{ route('profile.edit_form') }}" class="btn s tap">{{ __('app.edit_profile_btn') }}</a>
        </div>
    </div>

    @if($offeredWaitlist->isNotEmpty())
        <div class="card pad" style="margin-bottom:16px;border-color:var(--acc)">
            <div class="b sm" style="color:var(--acc);margin-bottom:10px">
                {{ $isRtl ? 'پیش‌نویس رزرو از لیست انتظار (نوبت آزاد شده برای شما!)' : 'Draft Waitlist Reservation (A Spot Opened for You!)' }}
            </div>
            @foreach($offeredWaitlist as $offer)
                <div class="row" style="margin-bottom:8px;flex-wrap:wrap;align-items:center">
                    <div class="grow">
                        <div class="b sm">{{ $offer->bookable?->displayName() }} — {{ $offer->service?->displayName() }}</div>
                        <div class="mute sm" dir="ltr">
                            {{ $offer->appointment_at->format('Y-m-d H:i') }}
                            • {{ __('app.waitlist_offer_expires', ['time' => $offer->offer_expires_at?->format('Y-m-d H:i')]) }}
                        </div>
                    </div>
                    <a href="{{ route('customer.waitlist.sandbox.show', $offer) }}" class="btn s tap">
                        {{ $isRtl ? 'پرداخت بیعانه (سندباکس)' : 'Pay Advance (Sandbox)' }}
                    </a>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Strictly Read-Only Profile Card (No Editable Inputs) -->
    <div class="card pad center" style="padding:30px">
        @if($user->avatar_path)
            <img src="{{ route('avatars.show', $user) }}" alt="{{ $user->name }}"
                 style="width:84px;height:84px;border-radius:50%;object-fit:cover;margin:0 auto;display:block;border:2px solid var(--acc)">
        @else
            <span class="av" style="width:84px;height:84px;margin:0 auto;font-size:28px;background:#8d6347">{{ $initial }}</span>
        @endif
        <div class="big" style="margin-top:12px">{{ $user->name }}</div>
        <div class="mute" dir="ltr">{{ $user->phone ?: $user->email }}</div>
        <div class="faint sm" style="margin-top:4px"><span dir="ltr">{{ $user->email }}</span> • {{ __('app.roles.' . $user->role) }}</div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-start" style="margin-top:22px">
            <div class="row" style="margin-bottom:0">
                <div class="grow">
                    <div class="mute sm">{{ __('app.city') }}</div>
                    <div class="b sm">{{ $user->city ?: '—' }}</div>
                </div>
            </div>
            <div class="row" style="margin-bottom:0">
                <div class="grow">
                    <div class="mute sm">{{ __('app.phone') }}</div>
                    <div class="b sm" dir="ltr">{{ $user->phone ?: '—' }}</div>
                </div>
            </div>
            <div class="row" style="margin-bottom:0">
                <div class="grow">
                    <div class="mute sm">{{ __('app.preferred_language') }}</div>
                    <div class="b sm">{{ $user->preferred_locale === 'fa' ? 'فارسی (RTL)' : 'English (LTR)' }}</div>
                </div>
            </div>
        </div>

        <div style="margin-top:18px;display:flex;flex-wrap:wrap;justify-content:center;gap:10px">
            <a href="{{ route('profile.edit_form') }}" class="btn s tap">{{ __('app.edit_profile_btn') }}</a>
            @if(! $user->hasVerifiedEmail())
                <a href="{{ route('profile.edit_form') }}#verify-email" class="btn ghost s tap">{{ __('app.verify_code_btn') }}</a>
            @endif
        </div>
    </div>

    <div class="row" style="margin-top:16px">
        <svg class="ic" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="6" width="18" height="13" rx="3"/><path d="M3 10h18M16 14.5h2"/></svg>
        <div class="grow">{{ __('app.wallet_credit_label') }}<div class="mute sm">{{ __('app.wallet_credit_sub') }}</div></div>
        <b>{{ number_format((float) $refundedCredit) }} {{ __('app.currency') }}</b>
    </div>

    <details class="card pad" style="margin-bottom:10px">
        <summary style="display:flex;align-items:center;gap:14px;cursor:pointer;list-style:none">
            <svg class="ic" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 17V11a6 6 0 1112 0v6l2 2H4z"/><path d="M10 21h4"/></svg>
            <span class="grow">{{ __('app.notifications_title') }}</span>
            <span class="mute">{{ $recentNotifications->count() }}</span>
        </summary>
        <div class="hr"></div>
        @forelse($recentNotifications as $notif)
            <div class="row" style="margin-bottom:8px;flex-wrap:wrap">
                <div class="grow">
                    <div class="b sm">
                        {{ $notif->displayTitle() }}
                        @if($notif->read_at === null)
                            <span class="tag" style="margin-inline-start:6px;font-size:10px">{{ $isRtl ? 'جدید' : 'New' }}</span>
                        @endif
                    </div>
                    @if($notif->displayBody())
                        <div class="mute sm">{{ $notif->displayBody() }}</div>
                    @endif
                </div>
                <a href="{{ route('notifications.open', $notif) }}" class="btn alt s tap">
                    {{ __('app.view_notification_btn') }}
                </a>
            </div>
        @empty
            <div class="mute sm">{{ __('app.no_notifications') }}</div>
        @endforelse
    </details>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="row tap" style="width:100%;color:var(--bad)">
            <svg class="ic" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 4H5v16h4M15 8l4 4-4 4M19 12H9"/></svg>
            <span class="grow">{{ __('app.nav_logout') }}</span>
        </button>
    </form>
</div>
@endsection
