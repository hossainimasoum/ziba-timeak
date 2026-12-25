@extends('layouts.app')

@section('title', __('app.edit_profile_btn'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'fa';
@endphp

<div class="pwrap" style="padding-top:24px">
    <div class="hdr">
        <h1>{{ __('app.edit_profile_section') }}</h1>
        <a href="{{ route('profile.edit') }}" class="btn ghost s tap">{{ __('app.back_to_profile_btn') }}</a>
    </div>

    <div class="card pad">
        @if($user->avatar_path)
            <div class="flex flex-wrap items-center gap-4" style="margin-bottom:16px">
                <img src="{{ route('avatars.show', $user) }}" alt="{{ $user->name }}"
                     style="width:68px;height:68px;border-radius:50%;object-fit:cover;border:2px solid var(--acc)">
                <form method="POST" action="{{ route('profile.avatar.delete') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn ghost s" style="color:var(--bad);border-color:rgba(232,131,127,.4)">
                        {{ $isRtl ? 'حذف تصویر پروفایل' : 'Delete Profile Photo' }}
                    </button>
                </form>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="sm:col-span-2">
                    <label class="l">{{ $isRtl ? 'تصویر پروفایل' : 'Profile Photo' }}</label>
                    <label class="nb-upload" data-nb-upload
                           data-change-label="{{ $isRtl ? 'تغییر عکس' : 'Change Photo' }}"
                           data-ready-suffix="{{ $isRtl ? ' • آماده ذخیره' : ' • Ready to save' }}">
                        <div class="nb-upload-thumb round" data-nb-thumb>
                            @if($user->avatar_path)
                                <img src="{{ route('avatars.show', $user) }}" alt="{{ $user->name }}">
                            @else
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/>
                                    <circle cx="12" cy="13" r="4"/>
                                </svg>
                            @endif
                        </div>
                        <div class="grow" style="min-width:0">
                            <div class="b sm" data-nb-filename style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                {{ $isRtl ? 'برای انتخاب یا کشیدن تصویر کلیک کنید' : 'Click or drop a profile photo here' }}
                            </div>
                            <div class="mute sm" data-nb-sub style="font-size:11.5px">
                                {{ $isRtl ? 'فرمت‌های JPG، PNG، WEBP — تا ۱۵ مگابایت' : 'JPG, PNG, WEBP — up to 15 MB' }}
                            </div>
                        </div>
                        <span class="nb-upload-btn" data-nb-btn>{{ $isRtl ? 'انتخاب تصویر' : 'Choose Photo' }}</span>
                        <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,.gif">
                    </label>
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
                        <option value="fa" @selected(old('preferred_locale', $user->preferred_locale) === 'fa')>فارسی (RTL)</option>
                        <option value="en" @selected(old('preferred_locale', $user->preferred_locale) === 'en')>English (LTR)</option>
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
            <div style="margin-top:20px;display:flex;justify-content:flex-end;gap:10px">
                <a href="{{ route('profile.edit') }}" class="btn ghost s">{{ $isRtl ? 'انصراف' : 'Cancel' }}</a>
                <button type="submit" class="btn s tap">{{ __('app.save_account_changes_btn') }}</button>
            </div>
        </form>
    </div>

    @if(! $user->hasVerifiedEmail())
        <div id="verify-email" class="card pad" style="margin-top:16px">
            <div class="b sm" style="margin-bottom:8px">{{ $isRtl ? 'تأیید آدرس ایمیل (بدون نیاز به VPN)' : 'Verify Email Address (No VPN Needed)' }}</div>
            @if(! empty($inAppVerificationCode))
                <p class="mute sm" style="margin-bottom:10px">
                    {{ $isRtl ? 'کد ۶ رقمی تأیید شما:' : 'Your 6-digit verification code:' }}
                    <strong dir="ltr" style="color:var(--acc);letter-spacing:3px;margin-inline-start:6px">{{ $inAppVerificationCode }}</strong>
                </p>
            @endif
            <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center">
                <form method="POST" action="{{ route('verification.code') }}" style="display:inline-flex;gap:8px;align-items:center">
                    @csrf
                    <input type="text" name="code" value="{{ $inAppVerificationCode ?? '' }}" maxlength="6" placeholder="6-digit code" dir="ltr" class="inp" style="width:150px;padding:9px 12px;text-align:center">
                    <button type="submit" class="btn s tap">{{ __('app.verify_code_btn') }}</button>
                </form>
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn ghost s tap">{{ __('app.resend_verification_btn') }}</button>
                </form>
            </div>
        </div>
    @endif

    @if(! $user->isPlatformOwner())
        <div class="card pad" style="margin-top:16px;border-color:rgba(232,131,127,.38)">
            <div class="b sm" style="color:var(--bad);margin-bottom:6px">
                {{ $isRtl ? 'حذف حساب کاربری' : 'Delete Profile / Account' }}
            </div>
            <p class="mute sm" style="margin-bottom:14px">
                {{ $isRtl
                    ? 'با حذف حساب کاربری، اطلاعات پروفایل و نوبت‌های شما برای همیشه پاک می‌شوند.'
                    : 'Permanently delete your profile and associated bookings. This action cannot be undone.' }}
            </p>
            <form method="POST" action="{{ route('profile.destroy') }}"
                  onsubmit="return confirm('{{ $isRtl ? 'آیا از حذف دائمی حساب کاربری خود مطمئن هستید؟' : 'Are you sure you want to permanently delete your profile?' }}')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn ghost s" style="color:var(--bad);border-color:rgba(232,131,127,.45)">
                    {{ $isRtl ? 'حذف دائمی پروفایل' : 'Delete My Profile' }}
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
