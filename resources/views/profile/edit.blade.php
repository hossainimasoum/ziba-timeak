@extends('layouts.app')

@section('title', __('app.nav_profile_short'))

@section('content')
@php
    $initial = mb_substr(trim($user->name), 0, 1) ?: '؟';
    $refundedCredit = $refundedCredit ?? 0;
    $recentNotifications = $recentNotifications ?? collect();
@endphp

<!-- Nowbat-Ara Profile UI + Full Edit Name, Phone, Email, City, Language & Password Functionality -->
<div class="max-w-[820px] mx-auto px-5 sm:px-8 py-10 space-y-5">
    <!-- Top Header -->
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-[26px] sm:text-[32px] font-bold v-text">
            {{ __('app.nav_profile_short') }}
        </h1>

        <div class="flex items-center gap-2.5">
            @if($user->hasVerifiedEmail())
                <span class="rounded-full px-3.5 py-1 text-xs font-semibold" style="background: rgba(134, 201, 168, 0.16); color: var(--v-ok);">
                    {{ __('app.email_verified_badge') }}
                </span>
            @endif
        </div>
    </div>

    <!-- Centered Avatar & Identity Hero Card (Matches Nowbat-Ara Screenshot) -->
    <div class="v-card p-7 sm:p-8 text-center space-y-2.5">
        <div class="mx-auto rounded-full flex items-center justify-center text-2xl font-bold shadow-md"
             style="width: 76px; height: 76px; background: #B0785A; color: #FFFFFF;">
            {{ $initial }}
        </div>
        <div class="text-xl font-bold v-text pt-1">{{ $user->name }}</div>
        <div class="text-sm v-muted" dir="ltr">{{ $user->phone ?: $user->email }}</div>
        <div class="text-xs v-subtle" dir="ltr">{{ $user->email }} • {{ __('app.roles.' . $user->role) }}</div>

        @if(! $user->hasVerifiedEmail())
            <div class="pt-3 flex flex-wrap items-center justify-center gap-2">
                <form method="POST" action="{{ route('verification.code') }}" class="inline-flex items-center gap-1.5">
                    @csrf
                    <input type="text" name="code" maxlength="6" placeholder="6-digit code" dir="ltr"
                           class="vand-input px-3 py-1.5 text-xs w-32 text-center font-mono">
                    <button type="submit" class="v-btn-primary px-4 py-1.5 text-xs">
                        {{ __('app.verify_code_btn') }}
                    </button>
                </form>
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="v-btn-outline px-4 py-1.5 text-xs">
                        {{ __('app.resend_verification_btn') }}
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Editable Name & User Account Settings Card (Requested: "add functionality so that the user can change their name and other user-related functions") -->
    <div class="v-card p-6 sm:p-7">
        <div class="flex items-center justify-between border-b v-border pb-3.5 mb-5">
            <div class="flex items-center gap-2.5">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="v-acc-text">
                    <path d="M4 20h4L19 9l-4-4L4 16z"/>
                </svg>
                <h2 class="text-base font-bold v-text">{{ __('app.edit_profile_section') }}</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.full_name') }}</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full vand-input px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required dir="ltr"
                           class="w-full vand-input px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.email') }}</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" dir="ltr"
                           class="w-full vand-input px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.city') }}</label>
                    <input type="text" name="city" value="{{ old('city', $user->city) }}" required
                           class="w-full vand-input px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.preferred_language') }}</label>
                    <select name="preferred_locale" class="w-full vand-input px-4 py-2.5 text-sm">
                        <option value="fa" @selected($user->preferred_locale === 'fa')>فارسی (RTL)</option>
                        <option value="en" @selected($user->preferred_locale === 'en')>English (LTR)</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t v-border grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.new_password_optional') }}</label>
                    <input type="password" name="password" placeholder="••••••••"
                           class="w-full vand-input px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.confirm_password') }}</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••"
                           class="w-full vand-input px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="v-btn-primary px-7 py-2.5 text-sm">
                    {{ __('app.save_profile') }}
                </button>
            </div>
        </form>
    </div>

    <!-- Wallet Credit Row (اعتبار کیف پول · بیعانه‌های برگشتی) -->
    <div class="v-card px-5 py-4 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="v-acc-text">
                <rect x="3" y="6" width="18" height="13" rx="3"/><path d="M3 10h18M16 14.5h2"/>
            </svg>
            <div>
                <div class="text-sm font-semibold v-text">{{ __('app.wallet_credit_label') }}</div>
                <div class="text-xs v-muted">{{ __('app.wallet_credit_sub') }}</div>
            </div>
        </div>
        <strong class="text-sm font-bold v-text">{{ number_format((float) $refundedCredit) }} {{ __('app.currency') }}</strong>
    </div>

    <!-- Expandable Notifications Row (اعلان‌ها) -->
    <details class="v-card px-5 py-4 group">
        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none">
            <div class="flex items-center gap-3.5">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="v-acc-text">
                    <path d="M6 17V11a6 6 0 1112 0v6l2 2H4z"/><path d="M10 21h4"/>
                </svg>
                <span class="text-sm font-semibold v-text">{{ __('app.notifications_title') }}</span>
            </div>
            <span class="text-xs v-muted font-semibold">{{ $recentNotifications->count() }}</span>
        </summary>

        <div class="mt-4 pt-3 border-t v-border space-y-2.5">
            @forelse($recentNotifications as $notif)
                <a href="{{ $notif->link ?: '#' }}" class="block rounded-xl border v-border p-3 text-xs hover:border-[var(--v-acc)] transition">
                    <div class="font-semibold v-text">
                        {{ app()->getLocale() === 'fa' ? ($notif->title_fa ?: $notif->title_en) : ($notif->title_en ?: $notif->title_fa) }}
                    </div>
                    @if($notif->body_fa || $notif->body_en)
                        <div class="v-muted mt-0.5">
                            {{ app()->getLocale() === 'fa' ? ($notif->body_fa ?: $notif->body_en) : ($notif->body_en ?: $notif->body_fa) }}
                        </div>
                    @endif
                </a>
            @empty
                <div class="text-xs v-muted py-2">{{ __('app.no_notifications') }}</div>
            @endforelse
        </div>
    </details>

    <!-- Role Switcher Row (تغییر نقش دمو — only when demo_login_enabled is active) -->
    @if(config('app.demo_login_enabled'))
        <details id="role-switch-card" class="v-card px-5 py-4">
            <summary class="flex items-center justify-between gap-4 cursor-pointer list-none">
                <div class="flex items-center gap-3.5">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="v-acc-text">
                        <path d="M7 7h12l-3-3M17 17H5l3 3"/>
                    </svg>
                    <span class="text-sm font-semibold v-text">{{ __('app.switch_role_demo') }}</span>
                </div>
                <span class="text-xs v-muted">{{ __('app.roles.' . $user->role) }}</span>
            </summary>

            <div class="mt-4 pt-3 border-t v-border flex flex-wrap gap-2">
                @foreach(['customer', 'salon_owner', 'mobile_stylist', 'admin'] as $rKey)
                    <form method="POST" action="{{ route('profile.switch_role', $rKey) }}">
                        @csrf
                        <button type="submit"
                                class="px-4 py-2 rounded-full border text-xs transition {{ $user->role === $rKey ? 'v-btn-primary border-transparent' : 'v-border-strong v-muted hover:v-text' }}">
                            {{ __('app.roles.' . $rKey) }}
                        </button>
                    </form>
                @endforeach
            </div>
        </details>
    @endif

    <!-- Logout Row (خروج) -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="w-full v-card px-5 py-4 flex items-center justify-between gap-4 hover:border-[var(--v-bad)] transition text-start"
                style="color: var(--v-bad);">
            <div class="flex items-center gap-3.5">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 6l12 12M18 6L6 18"/>
                </svg>
                <span class="text-sm font-semibold">{{ __('app.nav_logout') }}</span>
            </div>
        </button>
    </form>
</div>
@endsection
