@extends('layouts.app')

@section('title', __('app.reset_password_title'))

@section('content')
<div class="max-w-md mx-auto px-5 sm:px-8 py-14">
    <div class="v-card p-7 sm:p-9">
        <h1 class="text-[26px] font-light v-text">{{ __('app.reset_password_title') }}</h1>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.email') }}</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required dir="ltr" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.password') }}</label>
                <input type="password" name="password" required autofocus class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.confirm_password') }}</label>
                <input type="password" name="password_confirmation" required class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <button type="submit" class="w-full h-[45px] v-btn-primary text-sm font-normal">
                {{ __('app.reset_password_btn') }}
            </button>
        </form>

        <p class="mt-6 text-center text-xs v-muted">
            <a href="{{ route('login') }}" class="v-text hover:underline">{{ __('app.back_to_login') }}</a>
        </p>
    </div>
</div>
@endsection
