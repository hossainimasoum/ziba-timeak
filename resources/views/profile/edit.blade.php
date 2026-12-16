@extends('layouts.app')

@section('title', __('app.profile_title'))

@section('content')
<div class="max-w-2xl mx-auto px-5 sm:px-8 py-12 space-y-6">
    <div class="border-b v-border pb-4 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-[28px] font-light v-text">{{ __('app.profile_title') }}</h1>
            <p class="mt-1 text-xs v-muted" dir="ltr">{{ $user->email }}</p>
        </div>
        @if($user->hasVerifiedEmail())
            <span class="rounded-[3px] v-btn-primary px-3 py-1 text-[11px]">{{ __('app.email_verified_badge') }}</span>
        @else
            <div class="flex flex-wrap items-center gap-2">
                <form method="POST" action="{{ route('verification.code') }}" class="flex items-center gap-1.5">
                    @csrf
                    <input type="text" name="code" maxlength="6" placeholder="6-digit code" dir="ltr"
                           class="vand-input px-2.5 py-1 text-xs w-28 text-center font-mono">
                    <button type="submit" class="v-btn-primary px-3 py-1.5 text-xs">
                        {{ __('app.verify_code_btn') }}
                    </button>
                </form>
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="v-btn-outline px-3 py-1.5 text-xs">
                        {{ __('app.resend_verification_btn') }}
                    </button>
                </form>
            </div>
        @endif
    </div>

    <div class="v-card p-6 sm:p-8">
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.full_name') }}</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required dir="ltr" class="w-full vand-input px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.city') }}</label>
                    <input type="text" name="city" value="{{ old('city', $user->city) }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.preferred_language') }}</label>
                    <select name="preferred_locale" class="w-full vand-input px-3.5 py-2.5 text-sm">
                        <option value="en" @selected($user->preferred_locale === 'en')>English (LTR)</option>
                        <option value="fa" @selected($user->preferred_locale === 'fa')>فارسی (RTL)</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t v-border grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.new_password_optional') }}</label>
                    <input type="password" name="password" class="w-full vand-input px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.confirm_password') }}</label>
                    <input type="password" name="password_confirmation" class="w-full vand-input px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="v-btn-primary px-6 py-2.5 text-sm font-normal">
                    {{ __('app.save_profile') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
