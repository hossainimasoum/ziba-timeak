@extends('layouts.app')

@section('title', __('app.login_title'))

@section('content')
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
        <a href="{{ route('home') }}" class="logo" style="margin-bottom:24px"><i></i>{{ __('app.brand_name') }}</a>
        <h1>{{ __('app.nav_login') }}</h1>
        <p class="mute">{{ __('app.login_subtitle') }}</p>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label class="l">{{ __('app.email') }}</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus dir="ltr" class="inp" placeholder="you@example.com">

            <label class="l">{{ __('app.password') }}</label>
            <input type="password" name="password" required class="inp" placeholder="••••••••">

            <div class="kv sm mute" style="margin-top:12px">
                <label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer">
                    <input type="checkbox" name="remember">
                    <span>{{ __('app.remember_me') }}</span>
                </label>
                <a href="{{ route('password.request') }}" class="lnk">{{ __('app.forgot_password_link') }}</a>
            </div>

            <div style="height:20px"></div>
            <button type="submit" class="btn block tap">{{ __('app.nav_login') }}</button>
        </form>

        <p class="mute sm" style="margin-top:16px">
            <a href="{{ route('register') }}" class="lnk">{{ __('app.register_title') }}</a>
        </p>

        @if(config('app.demo_login_enabled'))
            <div class="dm">
                <div class="mute sm" style="margin-bottom:10px">{{ __('app.quick_demo_login') }}</div>
                <div class="chips">
                    @foreach([
                        'customer' => __('app.roles.customer'),
                        'salon_owner' => __('app.roles.salon_owner'),
                        'mobile_stylist' => __('app.roles.mobile_stylist'),
                        'admin' => __('app.roles.admin'),
                        'platform_owner' => __('app.roles.platform_owner'),
                    ] as $roleKey => $roleLabel)
                        <form method="POST" action="{{ route('login.demo', $roleKey) }}">
                            @csrf
                            <button type="submit" class="chp tap">{{ $roleLabel }}</button>
                        </form>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
