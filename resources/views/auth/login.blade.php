@extends('layouts.app')

@section('title', __('app.login_title'))

@section('content')
<div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-14 grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
    <div class="v-card p-7 sm:p-9">
        <h1 class="text-[28px] font-light v-text">{{ __('app.login_title') }}</h1>
        <p class="mt-2 text-sm v-muted">{{ __('app.login_subtitle') }}</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
            @csrf
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus dir="ltr" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.password') }}</label>
                <input type="password" name="password" required class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div class="flex items-center justify-between text-xs v-muted">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded-[3px] border v-border-strong">
                    <span>{{ __('app.remember_me') }}</span>
                </label>
                <a href="{{ route('password.request') }}" class="v-text hover:underline">{{ __('app.forgot_password_link') }}</a>
            </div>
            <button type="submit" class="w-full h-[45px] v-btn-primary text-sm font-normal">
                {{ __('app.nav_login') }}
            </button>
        </form>

        <p class="mt-6 text-center text-xs v-muted">
            <a href="{{ route('register') }}" class="v-text hover:underline">{{ __('app.register_title') }}</a>
        </p>
    </div>

    @if(config('app.demo_login_enabled'))
    <div class="rounded-[3px] border v-border v-surface-alt p-7 sm:p-9">
        <h2 class="text-xl font-light v-text">{{ __('app.quick_demo_login') }}</h2>
        <p class="mt-2 text-xs v-muted">Password: <code class="v-surface v-text px-2 py-0.5 rounded-[3px] border v-border">password</code></p>

        <div class="mt-6 space-y-3">
            @foreach([
                'customer' => 'customer@zibatime.test',
                'salon_owner' => 'owner@zibatime.test',
                'mobile_stylist' => 'stylist@zibatime.test',
                'admin' => 'admin@zibatime.test',
                'platform_owner' => config('app.platform_owner_email', 'founder@zibatime.test'),
            ] as $roleKey => $demoEmail)
                <form method="POST" action="{{ route('login.demo', $roleKey) }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-between v-card v-card-hover px-4 py-3.5 text-start transition">
                        <div>
                            <div class="text-sm font-normal v-text">{{ __('app.roles.' . $roleKey) }}</div>
                            <div class="text-xs v-muted mt-0.5" dir="ltr">{{ $demoEmail }}</div>
                        </div>
                        <span class="v-btn-primary px-4 py-1.5 text-xs font-normal">
                            {{ __('app.nav_login') }}
                        </span>
                    </button>
                </form>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
