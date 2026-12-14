@extends('layouts.app')

@section('title', __('app.stylist_dashboard_title'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-espresso">{{ __('app.stylist_dashboard_title') }}</h1>
            @if($stylist)
                <div class="mt-1 flex items-center gap-2 text-xs">
                    <x-status-badge :status="$stylist->status" />
                    @if($stylist->admin_note)
                        <span class="text-stone-600">{{ $stylist->admin_note }}</span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.total_bookings') }}</div><div class="mt-1 text-2xl font-bold text-espresso">{{ $stats['total'] }}</div></div>
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.pending_confirmations') }}</div><div class="mt-1 text-2xl font-bold text-sky-700">{{ $stats['awaiting'] }}</div></div>
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.confirmed_bookings') }}</div><div class="mt-1 text-2xl font-bold text-emerald-700">{{ $stats['confirmed'] }}</div></div>
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.completed_bookings') }}</div><div class="mt-1 text-2xl font-bold text-amber-800">{{ $stats['completed'] }}</div></div>
    </div>

    <!-- Profile & Coverage Area -->
    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-bold text-espresso mb-2">{{ __('app.stylist_profile_tab') }}</h2>
        @if(! $stylist)
            <p class="text-sm text-amber-800 mb-4">{{ __('app.create_stylist_prompt') }}</p>
        @endif

        <form method="POST" action="{{ route('stylist.profile.save') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.name_en') }}</label>
                <input type="text" name="display_name_en" value="{{ old('display_name_en', $stylist?->display_name_en) }}" required class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.name_fa') }}</label>
                <input type="text" name="display_name_fa" value="{{ old('display_name_fa', $stylist?->display_name_fa) }}" required dir="rtl" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.specialty_label') }}</label>
                <select name="specialty" required class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2 text-sm">
                    @foreach(\App\Models\MobileStylist::SPECIALTIES as $spec)
                        <option value="{{ $spec }}" @selected(old('specialty', $stylist?->specialty) === $spec)>{{ __('app.categories.' . $spec) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $stylist?->phone ?? auth()->user()->phone) }}" required dir="ltr" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.city_en') }}</label>
                <input type="text" name="city_en" value="{{ old('city_en', $stylist?->city_en) }}" required class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.city_fa') }}</label>
                <input type="text" name="city_fa" value="{{ old('city_fa', $stylist?->city_fa) }}" required dir="rtl" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.coverage_areas_en') }}</label>
                <input type="text" name="coverage_areas_en" value="{{ old('coverage_areas_en', $stylist?->coverage_areas_en) }}" required class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.coverage_areas_fa') }}</label>
                <input type="text" name="coverage_areas_fa" value="{{ old('coverage_areas_fa', $stylist?->coverage_areas_fa) }}" required dir="rtl" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.max_radius_km') }}</label>
                <input type="number" name="max_radius_km" min="1" max="200" value="{{ old('max_radius_km', $stylist?->max_radius_km ?? 15) }}" required class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.travel_fee') }}</label>
                <input type="number" name="travel_fee" step="0.01" min="0" value="{{ old('travel_fee', $stylist?->travel_fee ?? 0) }}" required class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.bio_en') }}</label>
                <textarea name="bio_en" rows="2" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">{{ old('bio_en', $stylist?->bio_en) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.bio_fa') }}</label>
                <textarea name="bio_fa" rows="2" dir="rtl" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">{{ old('bio_fa', $stylist?->bio_fa) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.deposit_card_info_label') }}</label>
                <input type="text" name="deposit_card_info" value="{{ old('deposit_card_info', $stylist?->deposit_card_info) }}" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div class="sm:col-span-2 flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-stone-700">
                    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $stylist?->is_available ?? true))>
                    <span>{{ __('app.available_for_requests') }}</span>
                </label>
                <button type="submit" class="rounded-xl bg-espresso px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-900 transition">
                    {{ __('app.save_stylist_profile') }}
                </button>
            </div>
        </form>
    </div>

    @if($stylist)
        <div>
            <h2 class="text-xl font-bold text-espresso mb-4">{{ __('app.stylist_services_tab') }}</h2>
            @include('partials.service-manager', [
                'services' => $services,
                'storeRoute' => route('stylist.services.store'),
                'updateRouteName' => 'stylist.services.update',
                'deleteRouteName' => 'stylist.services.delete',
            ])
        </div>

        <div>
            <h2 class="text-xl font-bold text-espresso mb-4">{{ __('app.stylist_requests_tab') }}</h2>
            @include('partials.booking-manager', [
                'bookings' => $bookings,
                'statusRouteName' => 'stylist.bookings.status',
            ])
        </div>
    @endif
</div>
@endsection
