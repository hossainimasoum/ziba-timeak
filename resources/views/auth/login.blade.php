@extends('layouts.app')

@section('title', __('app.login_title'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
    <div class="rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-espresso">{{ __('app.login_title') }}</h1>
        <p class="mt-1 text-sm text-stone-600">{{ __('app.login_subtitle') }}</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.password') }}</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none">
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-stone-600">
                <input type="checkbox" name="remember" class="rounded border-stone-300 text-amber-700">
                <span>{{ __('app.remember_me') }}</span>
            </label>
            <button type="submit" class="w-full rounded-xl bg-espresso py-3 text-sm font-semibold text-white hover:bg-amber-900 transition shadow-sm">
                {{ __('app.nav_login') }}
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-stone-600">
            <a href="{{ route('register') }}" class="font-semibold text-amber-800 hover:underline">{{ __('app.register_title') }}</a>
        </p>
    </div>

    <!-- One-Click Demo Accounts -->
    <div class="rounded-3xl border border-amber-200 bg-sand/70 p-6 sm:p-8">
        <h2 class="text-lg font-bold text-espresso">{{ __('app.quick_demo_login') }}</h2>
        <p class="mt-1 text-xs text-stone-600">Password for seeded accounts: <code class="bg-white px-1.5 py-0.5 rounded border border-stone-200">password</code></p>

        <div class="mt-5 space-y-3">
            @foreach([
                'customer' => 'customer@zibatime.test',
                'salon_owner' => 'owner@zibatime.test',
                'mobile_stylist' => 'stylist@zibatime.test',
                'admin' => 'admin@zibatime.test',
            ] as $roleKey => $demoEmail)
                <form method="POST" action="{{ route('login.demo', $roleKey) }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-between rounded-2xl border border-stone-200 bg-white px-4 py-3 text-start hover:border-amber-500 hover:bg-amber-50/40 transition shadow-sm">
                        <div>
                            <div class="text-sm font-bold text-espresso">{{ __('app.roles.' . $roleKey) }}</div>
                            <div class="text-xs text-stone-500" dir="ltr">{{ $demoEmail }}</div>
                        </div>
                        <span class="rounded-lg bg-espresso px-3 py-1.5 text-xs font-semibold text-white">
                            {{ __('app.nav_login') }}
                        </span>
                    </button>
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
