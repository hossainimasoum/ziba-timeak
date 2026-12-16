@extends('layouts.app')

@section('title', __('app.register_title'))

@section('content')
@php
    $selectedRole = old('role', request()->query('role', 'customer'));
@endphp
<!-- Split Editorial Registration Form matching index.html -->
<section class="min-h-[calc(100svh-76px)] grid grid-cols-1 lg:grid-cols-2">
    <div class="hidden lg:flex relative items-end p-14 overflow-hidden border-e v-border"
         style="background: radial-gradient(circle at 25% 18%, rgba(255, 232, 205, 0.26), transparent 44%), linear-gradient(150deg, #4b2d3d, #7b5a45 90%);">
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

    <div class="flex flex-col justify-center px-5 sm:px-10 py-12 max-w-[560px] w-full mx-auto">
        <h1 class="text-[36px] sm:text-[42px] font-extralight v-text leading-tight">
            {{ __('app.nav_register') }}
        </h1>
        <p class="mt-1.5 text-sm v-muted">{{ __('app.register_subtitle') }}</p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.full_name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full vand-input px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required dir="ltr" placeholder="09123456789" class="w-full vand-input px-4 py-3 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required dir="ltr" class="w-full vand-input px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.city') }}</label>
                    <input type="text" name="city" value="{{ old('city') }}" required class="w-full vand-input px-4 py-3 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.account_type') }}</label>
                <select name="role" required class="w-full vand-input px-4 py-3 text-sm">
                    <option value="customer" @selected($selectedRole === 'customer')>{{ __('app.roles.customer') }}</option>
                    <option value="salon_owner" @selected($selectedRole === 'salon_owner')>{{ __('app.roles.salon_owner') }}</option>
                    <option value="mobile_stylist" @selected($selectedRole === 'mobile_stylist')>{{ __('app.roles.mobile_stylist') }}</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.password') }}</label>
                    <input type="password" name="password" required class="w-full vand-input px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-xs v-muted mb-1.5">{{ __('app.confirm_password') }}</label>
                    <input type="password" name="password_confirmation" required class="w-full vand-input px-4 py-3 text-sm">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full min-h-[48px] v-btn-primary text-sm">
                    {{ __('app.nav_register') }}
                </button>
            </div>
        </form>

        <p class="mt-5 text-xs v-muted">
            <a href="{{ route('login') }}" class="v-acc-text border-b pb-0.5 hover:opacity-85" style="border-color: var(--v-acc);">
                {{ __('app.nav_login') }}
            </a>
        </p>
    </div>
</section>
@endsection
