@extends('layouts.app')

@section('title', __('app.login_title'))

@section('content')
<div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-14 grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
    <div class="rounded-[3px] border border-black/15 bg-white p-7 sm:p-9">
        <h1 class="text-[28px] font-light text-[#0D0D0D]">{{ __('app.login_title') }}</h1>
        <p class="mt-2 text-sm text-[#666666]">{{ __('app.login_subtitle') }}</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
            @csrf
            <div>
                <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus dir="ltr" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.password') }}</label>
                <input type="password" name="password" required class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-[#666666]">
                <input type="checkbox" name="remember" class="rounded-[3px] border-black/25 bg-white">
                <span>{{ __('app.remember_me') }}</span>
            </label>
            <button type="submit" class="w-full h-[45px] rounded-[3px] bg-[#0D0D0D] text-sm font-normal text-white hover:bg-[#444444] transition">
                {{ __('app.nav_login') }}
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-[#666666]">
            <a href="{{ route('register') }}" class="text-[#0D0D0D] hover:underline">{{ __('app.register_title') }}</a>
        </p>
    </div>

    <!-- One-Click Demo Accounts -->
    <div class="rounded-[3px] border border-black/15 bg-[#FAFAFA] p-7 sm:p-9">
        <h2 class="text-xl font-light text-[#0D0D0D]">{{ __('app.quick_demo_login') }}</h2>
        <p class="mt-2 text-xs text-[#666666]">Password: <code class="bg-white text-[#0D0D0D] px-2 py-0.5 rounded-[3px] border border-black/15">password</code></p>

        <div class="mt-6 space-y-3">
            @foreach([
                'customer' => 'customer@zibatime.test',
                'salon_owner' => 'owner@zibatime.test',
                'mobile_stylist' => 'stylist@zibatime.test',
                'admin' => 'admin@zibatime.test',
            ] as $roleKey => $demoEmail)
                <form method="POST" action="{{ route('login.demo', $roleKey) }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-between rounded-[3px] border border-black/15 bg-white px-4 py-3.5 text-start hover:border-black transition">
                        <div>
                            <div class="text-sm font-normal text-[#0D0D0D]">{{ __('app.roles.' . $roleKey) }}</div>
                            <div class="text-xs text-[#666666] mt-0.5" dir="ltr">{{ $demoEmail }}</div>
                        </div>
                        <span class="rounded-[3px] bg-[#0D0D0D] px-4 py-1.5 text-xs font-normal text-white">
                            {{ __('app.nav_login') }}
                        </span>
                    </button>
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
