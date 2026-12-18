@extends('layouts.app')

@section('title', __('app.register_title'))

@section('content')
@php $selectedRole = old('role', request()->query('role', 'customer')); @endphp
<section class="auth pg">
    <div class="auth-vis">
        <span class="deco">
            <svg class="ic" width="260" height="260" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="6" cy="6" r="2.6"/><circle cx="6" cy="18" r="2.6"/><path d="M8 7.5L20 18M8 16.5L20 6"/>
            </svg>
        </span>
        <div class="q">{{ __('app.auth_visual_quote_1') }}<br>{{ __('app.auth_visual_quote_2') }}</div>
    </div>

    <div class="auth-box">
        <a href="{{ route('home') }}" class="logo" style="margin-bottom:24px"><img src="/images/nobatino-logo.svg" alt="{{ __('app.brand_name') }}">{{ __('app.brand_name') }}</a>
        <h1>{{ __('app.nav_register') }}</h1>
        <p class="mute">{{ __('app.register_subtitle') }}</p>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <label class="l">{{ __('app.full_name') }}</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="inp">

            <label class="l">{{ __('app.phone') }}</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required dir="ltr" class="inp" placeholder="09123456789">

            <label class="l">{{ __('app.email') }}</label>
            <input type="email" name="email" value="{{ old('email') }}" required dir="ltr" class="inp">

            <label class="l">{{ __('app.city') }}</label>
            <input type="text" name="city" value="{{ old('city') }}" required class="inp">

            <label class="l">{{ __('app.account_type') }}</label>
            <select name="role" required class="inp">
                <option value="customer" @selected($selectedRole === 'customer')>{{ __('app.roles.customer') }}</option>
                <option value="salon_owner" @selected($selectedRole === 'salon_owner')>{{ __('app.roles.salon_owner') }}</option>
                <option value="mobile_stylist" @selected($selectedRole === 'mobile_stylist')>{{ __('app.roles.mobile_stylist') }}</option>
            </select>

            <label class="l">{{ __('app.password') }}</label>
            <input type="password" name="password" required class="inp">

            <label class="l">{{ __('app.confirm_password') }}</label>
            <input type="password" name="password_confirmation" required class="inp">

            <div style="height:20px"></div>
            <button type="submit" class="btn block tap">{{ __('app.nav_register') }}</button>
        </form>

        <p class="mute sm" style="margin-top:16px">
            <a href="{{ route('login') }}" class="lnk">{{ __('app.nav_login') }}</a>
        </p>
    </div>
</section>
@endsection
