@extends('layouts.app')

@section('title', __('app.register_title'))

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-espresso">{{ __('app.register_title') }}</h1>
        <p class="mt-1 text-sm text-stone-600">{{ __('app.register_subtitle') }}</p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.full_name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required dir="ltr"
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required dir="ltr"
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.city') }}</label>
                    <input type="text" name="city" value="{{ old('city') }}" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.account_type') }}</label>
                <select name="role" required class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none">
                    <option value="customer" @selected(old('role') === 'customer')>{{ __('app.roles.customer') }}</option>
                    <option value="salon_owner" @selected(old('role') === 'salon_owner')>{{ __('app.roles.salon_owner') }}</option>
                    <option value="mobile_stylist" @selected(old('role') === 'mobile_stylist')>{{ __('app.roles.mobile_stylist') }}</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.password') }}</label>
                    <input type="password" name="password" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.confirm_password') }}</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none">
                </div>
            </div>

            <button type="submit" class="w-full rounded-xl bg-espresso py-3 text-sm font-semibold text-white hover:bg-amber-900 transition shadow-sm">
                {{ __('app.nav_register') }}
            </button>
        </form>
    </div>
</div>
@endsection
