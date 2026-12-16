@extends('layouts.app')

@section('title', __('app.login_title'))

@section('content')
<!-- Split Editorial Login Form from index.html -->
<section class="min-h-[calc(100svh-76px)] grid grid-cols-1 lg:grid-cols-2">
    <!-- Decorative Visual Panel from index.html (.auth-vis) -->
    <div class="hidden lg:flex relative items-end p-14 overflow-hidden border-e v-border"
         style="background: radial-gradient(circle at 25% 18%, rgba(255, 232, 205, 0.26), transparent 44%), linear-gradient(150deg, #4b2d3d, #7b5a45 90%);">
        <!-- Giant Subtle Scissors Watermark -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-3/5 pointer-events-none" style="color: rgba(255, 236, 210, 0.14);">
            <svg width="260" height="260" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="6" cy="6" r="2.6"/><circle cx="6" cy="18" r="2.6"/><path d="M8 7.5L20 18M8 16.5L20 6"/>
            </svg>
        </div>

        <div class="relative z-10 space-y-3 max-w-md" style="color: #F3EBE4;">
            <div class="inline-flex items-center gap-2 text-xs uppercase tracking-widest" style="color: #CDB089;">
                <span class="w-2 h-2 rotate-45 block" style="background: #CDB089;"></span>
                <span>{{ __('app.brand_name') }}</span>
            </div>
            <div class="text-3xl xl:text-4xl font-extralight leading-relaxed">
                {{ __('app.auth_visual_quote_1') }}<br>
                {{ __('app.auth_visual_quote_2') }}
            </div>
        </div>
    </div>

    <!-- Form Column from index.html (.auth-box) -->
    <div class="flex flex-col justify-center px-5 sm:px-10 py-12 max-w-[520px] w-full mx-auto">
        <h1 class="text-[38px] sm:text-[44px] font-extralight v-text leading-tight">
            {{ __('app.nav_login') }}
        </h1>
        <p class="mt-1.5 text-sm v-muted">
            {{ __('app.login_subtitle') }}
        </p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-4">
            @csrf
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus dir="ltr"
                       placeholder="you@example.com"
                       class="w-full vand-input px-4 py-3 text-sm">
            </div>

            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.password') }}</label>
                <input type="password" name="password" required
                       placeholder="••••••••"
                       class="w-full vand-input px-4 py-3 text-sm">
            </div>

            <div class="flex items-center justify-between text-xs v-muted pt-1">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border v-border-strong">
                    <span>{{ __('app.remember_me') }}</span>
                </label>
                <a href="{{ route('password.request') }}" class="v-acc-text hover:underline">
                    {{ __('app.forgot_password_link') }}
                </a>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full min-h-[48px] v-btn-primary text-sm">
                    {{ __('app.nav_login') }}
                </button>
            </div>
        </form>

        <p class="mt-5 text-xs v-muted">
            <a href="{{ route('register') }}" class="v-acc-text border-b pb-0.5 hover:opacity-85" style="border-color: var(--v-acc);">
                {{ __('app.register_title') }}
            </a>
        </p>

        @if(config('app.demo_login_enabled'))
            <!-- Dashed Quick Demo Chips Box from index.html (.dm) -->
            <div class="mt-7 rounded-2xl border border-dashed v-border-strong p-4">
                <div class="text-xs v-muted mb-3">{{ __('app.quick_demo_login') }}</div>
                <div class="flex flex-wrap gap-2">
                    @foreach([
                        'customer' => __('app.roles.customer'),
                        'salon_owner' => __('app.roles.salon_owner'),
                        'mobile_stylist' => __('app.roles.mobile_stylist'),
                        'admin' => __('app.roles.admin'),
                        'platform_owner' => __('app.roles.platform_owner'),
                    ] as $roleKey => $roleLabel)
                        <form method="POST" action="{{ route('login.demo', $roleKey) }}">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-1.5 rounded-full border v-border-strong text-xs v-muted hover:v-text hover:border-[var(--v-acc)] transition">
                                {{ $roleLabel }}
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
