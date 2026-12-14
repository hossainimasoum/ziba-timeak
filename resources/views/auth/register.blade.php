@extends('layouts.app')

@section('title', __('app.register_title'))

@section('content')
<div class="max-w-xl mx-auto px-5 sm:px-8 py-14">
    <div class="rounded-[3px] border border-black/15 bg-white p-7 sm:p-9">
        <h1 class="text-[28px] font-light text-[#0D0D0D]">{{ __('app.register_title') }}</h1>
        <p class="mt-2 text-sm text-[#666666]">{{ __('app.register_subtitle') }}</p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.full_name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required dir="ltr" class="w-full vand-input px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required dir="ltr" class="w-full vand-input px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.city') }}</label>
                    <input type="text" name="city" value="{{ old('city') }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.account_type') }}</label>
                <select name="role" required class="w-full vand-input px-3.5 py-2.5 text-sm">
                    <option value="customer" @selected(old('role') === 'customer')>{{ __('app.roles.customer') }}</option>
                    <option value="salon_owner" @selected(old('role') === 'salon_owner')>{{ __('app.roles.salon_owner') }}</option>
                    <option value="mobile_stylist" @selected(old('role') === 'mobile_stylist')>{{ __('app.roles.mobile_stylist') }}</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.password') }}</label>
                    <input type="password" name="password" required class="w-full vand-input px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.confirm_password') }}</label>
                    <input type="password" name="password_confirmation" required class="w-full vand-input px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <button type="submit" class="w-full h-[45px] rounded-[3px] bg-[#0D0D0D] text-sm font-normal text-white hover:bg-[#444444] transition mt-2">
                {{ __('app.nav_register') }}
            </button>
        </form>
    </div>
</div>
@endsection
