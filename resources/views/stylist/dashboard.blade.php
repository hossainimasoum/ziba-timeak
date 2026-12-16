@extends('layouts.app')

@section('title', __('app.stylist_dashboard_title'))

@section('content')
<div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-12 space-y-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b v-border pb-5">
        <div>
            <h1 class="text-[28px] sm:text-[32px] font-light v-text">{{ __('app.stylist_dashboard_title') }}</h1>
            @if($stylist)
                <div class="mt-2 flex items-center gap-3 text-xs">
                    <x-status-badge :status="$stylist->status" />
                    @if($stylist->admin_note)
                        <span class="v-muted">{{ $stylist->admin_note }}</span>
                    @endif
                </div>
            @endif
        </div>
        @if($stylist && $stylist->status === 'approved')
            <a href="{{ route('stylists.show', $stylist->slug) }}" class="v-btn-outline px-4 py-2 text-xs">
                {{ __('app.view_public_listing_btn') }}
            </a>
        @endif
    </div>

    @if($stylist && $stylist->status === 'pending')
        <div class="rounded-[3px] border v-border-strong v-surface-band p-4 text-xs v-text">
            ⏳ {{ __('app.pending_approval_banner') }}
        </div>
    @elseif($stylist && $stylist->status === 'approved')
        <div class="rounded-[3px] border v-border v-surface-alt p-4 text-xs v-text-secondary flex items-center justify-between gap-3">
            <span>✓ {{ __('app.approved_live_banner') }}</span>
            <a href="{{ route('stylists.show', $stylist->slug) }}" class="v-text underline">{{ __('app.view_public_listing_btn') }}</a>
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.total_bookings') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['total'] }}</div></div>
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.pending_confirmations') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['awaiting'] }}</div></div>
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.confirmed_bookings') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['confirmed'] }}</div></div>
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.completed_bookings') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['completed'] }}</div></div>
    </div>

    <div class="v-card p-6 sm:p-8">
        <h2 class="text-2xl font-light v-text mb-2">{{ __('app.stylist_profile_tab') }}</h2>
        @if(! $stylist)
            <p class="text-sm v-muted mb-4">{{ __('app.create_stylist_prompt') }}</p>
        @endif

        <form method="POST" action="{{ route('stylist.profile.save') }}" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.name_en') }}</label>
                <input type="text" name="display_name_en" value="{{ old('display_name_en', $stylist?->display_name_en) }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.name_fa') }}</label>
                <input type="text" name="display_name_fa" value="{{ old('display_name_fa', $stylist?->display_name_fa) }}" required dir="rtl" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.specialty_label') }}</label>
                <select name="specialty" required class="w-full vand-input px-3.5 py-2.5 text-sm">
                    @foreach(\App\Models\MobileStylist::SPECIALTIES as $spec)
                        <option value="{{ $spec }}" @selected(old('specialty', $stylist?->specialty) === $spec)>{{ __('app.categories.' . $spec) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $stylist?->phone ?? auth()->user()->phone) }}" required dir="ltr" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.city_en') }}</label>
                <input type="text" name="city_en" value="{{ old('city_en', $stylist?->city_en) }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.city_fa') }}</label>
                <input type="text" name="city_fa" value="{{ old('city_fa', $stylist?->city_fa) }}" required dir="rtl" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.coverage_areas_en') }}</label>
                <input type="text" name="coverage_areas_en" value="{{ old('coverage_areas_en', $stylist?->coverage_areas_en) }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.coverage_areas_fa') }}</label>
                <input type="text" name="coverage_areas_fa" value="{{ old('coverage_areas_fa', $stylist?->coverage_areas_fa) }}" required dir="rtl" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.max_radius_km') }}</label>
                <input type="number" name="max_radius_km" min="1" max="200" value="{{ old('max_radius_km', $stylist?->max_radius_km ?? 15) }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.travel_fee_in_toman') }}</label>
                <input type="number" name="travel_fee" step="1" min="0" value="{{ old('travel_fee', $stylist?->travel_fee ?? 0) }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.bio_en') }}</label>
                <textarea name="bio_en" rows="2" class="w-full vand-input px-3.5 py-2 text-sm">{{ old('bio_en', $stylist?->bio_en) }}</textarea>
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.bio_fa') }}</label>
                <textarea name="bio_fa" rows="2" dir="rtl" class="w-full vand-input px-3.5 py-2 text-sm">{{ old('bio_fa', $stylist?->bio_fa) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs v-muted mb-1.5">{{ __('app.deposit_card_info_label') }}</label>
                <input type="text" name="deposit_card_info" value="{{ old('deposit_card_info', $stylist?->deposit_card_info) }}" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div class="sm:col-span-2 flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs v-text-secondary">
                    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $stylist?->is_available ?? true))>
                    <span>{{ __('app.available_for_requests') }}</span>
                </label>
                <button type="submit" class="v-btn-primary px-6 py-2.5 text-sm font-normal">
                    {{ __('app.save_stylist_profile') }}
                </button>
            </div>
        </form>
    </div>

    @if($stylist)
        <div>
            <h2 class="text-2xl font-light v-text mb-4">{{ __('app.stylist_services_tab') }}</h2>
            @include('partials.service-manager', [
                'services' => $services,
                'storeRoute' => route('stylist.services.store'),
                'updateRouteName' => 'stylist.services.update',
                'deleteRouteName' => 'stylist.services.delete',
            ])
        </div>

        <div>
            <h2 class="text-2xl font-light v-text mb-4">{{ __('app.portfolio_gallery_title') }}</h2>
            @include('partials.photo-gallery-manager', [
                'photos' => $photos,
                'storeRoute' => route('stylist.photos.store'),
                'deleteRouteName' => 'stylist.photos.delete',
            ])
        </div>

        <div>
            <h2 class="text-2xl font-light v-text mb-4">{{ __('app.time_blocks_title') }}</h2>
            @include('partials.time-blocks-manager', [
                'timeBlocks' => $timeBlocks,
                'storeRoute' => route('stylist.time_blocks.store'),
                'deleteRouteName' => 'stylist.time_blocks.delete',
            ])
        </div>

        <div>
            <h2 class="text-2xl font-light v-text mb-4">{{ __('app.stylist_requests_tab') }}</h2>
            @include('partials.booking-manager', [
                'bookings' => $bookings,
                'statusRouteName' => 'stylist.bookings.status',
            ])
        </div>
    @endif
</div>
@endsection
