@extends('layouts.app')

@section('title', __('app.nav_profile_short'))

@section('content')
@php
    $initial = mb_substr(trim($user->name), 0, 1) ?: '؟';
    $refundedCredit = $refundedCredit ?? 0;
    $recentNotifications = $recentNotifications ?? collect();
@endphp

<div class="pwrap" style="padding-top:24px">
    <div class="hdr">
        <h1>{{ __('app.nav_profile_short') }}</h1>
        @if($user->hasVerifiedEmail())
            <span class="tag ok">{{ __('app.email_verified_badge') }}</span>
        @endif
    </div>

    <div class="card pad center" style="padding:30px">
        @if($user->avatar_path)
            <img src="{{ route('avatars.show', $user) }}" alt="{{ $user->name }}"
                 style="width:84px;height:84px;border-radius:50%;object-fit:cover;margin:0 auto;display:block;border:2px solid var(--acc)">
        @else
            <span class="av" style="width:84px;height:84px;margin:0 auto;font-size:28px;background:#8d6347">{{ $initial }}</span>
        @endif
        <div class="big" style="margin-top:12px">{{ $user->name }}</div>
        <div class="mute" dir="ltr">{{ $user->phone ?: $user->email }}</div>
        <div class="faint sm" style="margin-top:4px"><span dir="ltr">{{ $user->email }}</span> • {{ $user->city }} • {{ __('app.roles.' . $user->role) }}</div>

        <div style="margin-top:16px;display:flex;flex-wrap:wrap;justify-content:center;gap:10px">
            <button type="button" onclick="toggleUserProfileEdit()" class="btn s tap" id="openProfileEditBtn">
                {{ app()->getLocale() === 'fa' ? 'ویرایش پروفایل' : 'Edit Profile' }}
            </button>
            @if($user->avatar_path)
                <form method="POST" action="{{ route('profile.avatar.delete') }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn ghost s" style="color:var(--bad);border-color:rgba(232,131,127,.4)">
                        {{ app()->getLocale() === 'fa' ? 'حذف تصویر پروفایل' : 'Delete Profile Photo' }}
                    </button>
                </form>
            @endif
        </div>

        @if(! $user->hasVerifiedEmail())
            <div style="margin-top:16px;display:flex;flex-wrap:wrap;justify-content:center;gap:8px">
                <form method="POST" action="{{ route('verification.code') }}" style="display:inline-flex;gap:6px">
                    @csrf
                    <input type="text" name="code" maxlength="6" placeholder="6-digit code" dir="ltr" class="inp" style="width:130px;padding:8px 10px;text-align:center">
                    <button type="submit" class="btn s">{{ __('app.verify_code_btn') }}</button>
                </form>
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn ghost s">{{ __('app.resend_verification_btn') }}</button>
                </form>
            </div>
        @endif
    </div>

    <!-- Edit Name & Account Details (Collapsed until Edit Profile is clicked) -->
    <div id="userProfileEditCard" class="card pad {{ $errors->any() || request()->boolean('edit') ? '' : 'hidden' }}" style="margin-top:16px">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px">
            <div class="b">{{ __('app.edit_profile_section') }}</div>
            <button type="button" onclick="toggleUserProfileEdit()" class="btn ghost s">
                {{ app()->getLocale() === 'fa' ? 'بستن' : 'Close' }}
            </button>
        </div>
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="sm:col-span-2">
                    <label class="l">{{ app()->getLocale() === 'fa' ? 'تصویر پروفایل (JPG, PNG, WEBP — تا ۱۵ مگابایت)' : 'Profile Photo (JPG, PNG, WEBP — up to 15 MB)' }}</label>
                    <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,.gif" class="inp" style="padding:10px">
                </div>
                <div>
                    <label class="l">{{ __('app.full_name') }}</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="inp">
                </div>
                <div>
                    <label class="l">{{ __('app.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required dir="ltr" class="inp">
                </div>
                <div>
                    <label class="l">{{ __('app.email') }}</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" dir="ltr" class="inp">
                </div>
                <div>
                    <label class="l">{{ __('app.city') }}</label>
                    <input type="text" name="city" value="{{ old('city', $user->city) }}" required class="inp">
                </div>
                <div>
                    <label class="l">{{ __('app.preferred_language') }}</label>
                    <select name="preferred_locale" class="inp">
                        <option value="fa" @selected($user->preferred_locale === 'fa')>فارسی (RTL)</option>
                        <option value="en" @selected($user->preferred_locale === 'en')>English (LTR)</option>
                    </select>
                </div>
                <div>
                    <label class="l">{{ __('app.new_password_optional') }}</label>
                    <input type="password" name="password" class="inp" placeholder="••••••••">
                </div>
                <div>
                    <label class="l">{{ __('app.confirm_password') }}</label>
                    <input type="password" name="password_confirmation" class="inp" placeholder="••••••••">
                </div>
            </div>
            <div style="margin-top:18px;display:flex;justify-content:flex-end">
                <button type="submit" class="btn s tap">{{ __('app.save_profile') }}</button>
            </div>
        </form>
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
            <a href="{{ $notif->link ?: '#' }}" class="row" style="margin-bottom:8px">
                <div class="grow">
                    <div class="b sm">{{ app()->getLocale() === 'fa' ? ($notif->title_fa ?: $notif->title_en) : ($notif->title_en ?: $notif->title_fa) }}</div>
                    @if($notif->body_fa || $notif->body_en)
                        <div class="mute sm">{{ app()->getLocale() === 'fa' ? ($notif->body_fa ?: $notif->body_en) : ($notif->body_en ?: $notif->body_fa) }}</div>
                    @endif
                </div>
            </a>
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

<script>
function toggleUserProfileEdit() {
    var card = document.getElementById('userProfileEditCard');
    if (!card) return;
    var opening = card.classList.contains('hidden');
    card.classList.toggle('hidden');
    if (opening) {
        card.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}
</script>
@endsection
