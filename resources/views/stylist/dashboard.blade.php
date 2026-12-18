@extends('layouts.app')

@section('title', __('app.stylist_dashboard_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'fa'; @endphp
<div class="wrap" style="padding-top:20px;padding-bottom:90px;">
    <div class="hdr" style="border-bottom:1px solid var(--line);margin-bottom:16px;">
        <div>
            <h1>{{ __('app.stylist_dashboard_title') }}</h1>
            @if($stylist)
                <div class="meta" style="margin-top:6px">
                    <x-status-badge :status="$stylist->status" />
                    @if($stylist->admin_note)
                        <span class="mute sm">{{ $stylist->admin_note }}</span>
                    @endif
                </div>
            @endif
        </div>
        @if($stylist && $stylist->status === 'approved')
            <a href="{{ route('stylists.show', $stylist->slug) }}" class="btn ghost s">{{ __('app.view_public_listing_btn') }}</a>
        @endif
    </div>

    @if($stylist && $stylist->status === 'pending')
        <div class="row" style="border-color:var(--warn);margin-bottom:18px;">
            <span class="sm">⏳ {{ __('app.pending_approval_banner') }}</span>
        </div>
    @elseif($stylist && $stylist->status === 'approved')
        <div class="row" style="border-color:var(--ok);margin-bottom:18px;">
            <span class="grow sm">✓ {{ __('app.approved_live_banner') }}</span>
            <a href="{{ route('stylists.show', $stylist->slug) }}" class="lnk">{{ __('app.view_public_listing_btn') }}</a>
        </div>
    @endif

    <div class="statg">
        <div class="card stat"><span class="mute sm">{{ __('app.total_bookings') }}</span><b>{{ $stats['total'] }}</b></div>
        <div class="card stat"><span class="mute sm">{{ __('app.pending_confirmations') }}</span><b>{{ $stats['awaiting'] }}</b></div>
        <div class="card stat"><span class="mute sm">{{ __('app.confirmed_bookings') }}</span><b>{{ $stats['confirmed'] }}</b></div>
        <div class="card stat"><span class="mute sm">{{ __('app.completed_bookings') }}</span><b>{{ $stats['completed'] }}</b></div>
    </div>

    <!-- Horizontal Sub-Menu Tabs (Service Area & Profile | My Services | Work Portfolio Gallery | Block Calendar | Home Visit Requests) -->
    <div class="panel-tabs" role="tablist">
        <button type="button" data-stab="profile" onclick="switchStylistTab('profile')" class="on">{{ __('app.stylist_profile_tab') }}</button>
        @if($stylist)
            <button type="button" data-stab="services" onclick="switchStylistTab('services')">{{ __('app.stylist_services_tab') }} ({{ $services->count() }})</button>
            <button type="button" data-stab="gallery" onclick="switchStylistTab('gallery')">{{ __('app.portfolio_gallery_title') }} ({{ $photos->count() }})</button>
            <button type="button" data-stab="blocks" onclick="switchStylistTab('blocks')">{{ $isRtl ? 'برنامه کاری' : 'Working Schedule' }}</button>
            <button type="button" data-stab="requests" onclick="switchStylistTab('requests')">{{ __('app.stylist_requests_tab') }} ({{ $bookings->count() }})</button>
        @endif
    </div>

    <!-- TAB 1: Service Area & Profile (Compact Summary + Edit Profile Toggle) -->
    <div id="stylist-pane-profile" class="card pad">
        <div class="flex flex-wrap items-center justify-between gap-3" style="margin-bottom:12px">
            <h2 class="big">{{ __('app.stylist_profile_tab') }}</h2>
            @if($stylist)
                <button type="button" onclick="toggleStylistEditBox()" id="stylistEditToggleBtn" class="btn s tap">
                    {{ $isRtl ? 'ویرایش پروفایل و محدوده' : 'Edit Profile & Coverage' }}
                </button>
            @endif
        </div>

        @if($stylist)
            <div id="stylistSummaryBox" class="grid grid-cols-1 sm:grid-cols-2 gap-3" style="padding:4px 0">
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ $isRtl ? 'نام نمایشی' : 'Display Name' }}</div>
                        <div class="b">{{ $stylist->displayName() }}</div>
                    </div>
                    <span class="tag {{ $stylist->is_available ? 'ok' : 'warn' }}">
                        {{ $stylist->is_available ? ($isRtl ? 'آماده پذیرش' : 'Available') : ($isRtl ? 'غیرفعال موقت' : 'Paused') }}
                    </span>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ __('app.specialty_label') }} • {{ __('app.phone') }}</div>
                        <div class="b">{{ __('app.categories.' . $stylist->specialty) }} • <span dir="ltr">{{ $stylist->phone }}</span></div>
                    </div>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ $isRtl ? 'شهر و مناطق تحت پوشش' : 'City & Coverage Areas' }}</div>
                        <div class="b">{{ $stylist->displayCity() }} — {{ $stylist->displayCoverageAreas() }}</div>
                    </div>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ __('app.max_radius_km') }} • {{ __('app.travel_fee') }}</div>
                        <div class="b">{{ $stylist->max_radius_km }} km • {{ number_format((float) $stylist->travel_fee) }} {{ __('app.currency') }}</div>
                    </div>
                </div>
            </div>
        @else
            <p class="mute sm" style="margin-bottom:14px">{{ __('app.create_stylist_prompt') }}</p>
        @endif

        <div id="stylistEditFormBox" class="{{ (! $stylist || $errors->any()) ? '' : 'hidden' }}" style="margin-top:16px">
            @if($stylist)
                <div class="hr" style="margin-bottom:16px"></div>
            @endif
            <form method="POST" action="{{ route('stylist.profile.save') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="l">{{ __('app.name_en') }}</label>
                <input type="text" name="display_name_en" value="{{ old('display_name_en', $stylist?->display_name_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.name_fa') }}</label>
                <input type="text" name="display_name_fa" value="{{ old('display_name_fa', $stylist?->display_name_fa) }}" required dir="rtl" data-persian-field class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.specialty_label') }}</label>
                <select name="specialty" required class="inp">
                    @foreach(\App\Models\MobileStylist::SPECIALTIES as $spec)
                        <option value="{{ $spec }}" @selected(old('specialty', $stylist?->specialty) === $spec)>{{ __('app.categories.' . $spec) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="l">{{ __('app.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $stylist?->phone ?? auth()->user()->phone) }}" required dir="ltr" class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.city_en') }}</label>
                <input type="text" name="city_en" value="{{ old('city_en', $stylist?->city_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.city_fa') }}</label>
                <input type="text" name="city_fa" value="{{ old('city_fa', $stylist?->city_fa) }}" required dir="rtl" data-persian-field class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.coverage_areas_en') }}</label>
                <input type="text" name="coverage_areas_en" value="{{ old('coverage_areas_en', $stylist?->coverage_areas_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.coverage_areas_fa') }}</label>
                <input type="text" name="coverage_areas_fa" value="{{ old('coverage_areas_fa', $stylist?->coverage_areas_fa) }}" required dir="rtl" data-persian-field class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.max_radius_km') }}</label>
                <input type="number" name="max_radius_km" min="1" max="200" value="{{ old('max_radius_km', $stylist?->max_radius_km ?? 15) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.travel_fee_in_toman') }}</label>
                <input type="number" name="travel_fee" step="1" min="0" value="{{ old('travel_fee', $stylist?->travel_fee ?? 0) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.bio_en') }}</label>
                <textarea name="bio_en" rows="2" class="inp">{{ old('bio_en', $stylist?->bio_en) }}</textarea>
            </div>
            <div>
                <label class="l">{{ __('app.bio_fa') }}</label>
                <textarea name="bio_fa" rows="2" dir="rtl" data-persian-field class="inp">{{ old('bio_fa', $stylist?->bio_fa) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="l">{{ __('app.deposit_card_info_label') }}</label>
                <input type="text" name="deposit_card_info" value="{{ old('deposit_card_info', $stylist?->deposit_card_info) }}" class="inp">
            </div>
            <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-3 pt-2">
                <label class="inline-flex items-center gap-2 sm">
                    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $stylist?->is_available ?? true))>
                    <span>{{ __('app.available_for_requests') }}</span>
                </label>
                <div class="flex items-center gap-2">
                    @if($stylist)
                        <button type="button" onclick="toggleStylistEditBox()" class="btn ghost s">{{ $isRtl ? 'بستن' : 'Cancel' }}</button>
                    @endif
                    <button type="submit" class="btn s">{{ __('app.save_stylist_profile') }}</button>
                </div>
            </div>
        </form>
        </div>
    </div>

    @if($stylist)
        <div id="stylist-pane-services" class="hidden">
            @include('partials.service-manager', [
                'services' => $services,
                'storeRoute' => route('stylist.services.store'),
                'updateRouteName' => 'stylist.services.update',
                'deleteRouteName' => 'stylist.services.delete',
            ])
        </div>

        <div id="stylist-pane-gallery" class="hidden">
            @include('partials.photo-gallery-manager', [
                'photos' => $photos,
                'storeRoute' => route('stylist.photos.store'),
                'deleteRouteName' => 'stylist.photos.delete',
            ])
        </div>

        <div id="stylist-pane-blocks" class="hidden">
            @include('partials.time-blocks-manager', [
                'provider' => $stylist,
                'scheduleRoute' => route('stylist.schedule.save'),
                'timeBlocks' => $timeBlocks,
                'storeRoute' => route('stylist.time_blocks.store'),
                'deleteRouteName' => 'stylist.time_blocks.delete',
            ])
        </div>

        <div id="stylist-pane-requests" class="hidden">
            @include('partials.booking-manager', [
                'bookings' => $bookings,
                'statusRouteName' => 'stylist.bookings.status',
            ])
        </div>
    @endif
</div>

<script>
function toggleStylistEditBox() {
    var box = document.getElementById('stylistEditFormBox');
    if (!box) return;
    var opening = box.classList.contains('hidden');
    box.classList.toggle('hidden');
    if (opening) box.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
function switchStylistTab(tab) {
    ['profile', 'services', 'gallery', 'blocks', 'requests'].forEach(function (k) {
        var pane = document.getElementById('stylist-pane-' + k);
        var btn = document.querySelector('[data-stab="' + k + '"]');
        if (pane) pane.classList.toggle('hidden', k !== tab);
        if (btn) btn.classList.toggle('on', k === tab);
    });
    try { sessionStorage.setItem('ziba_stylist_tab', tab); } catch (e) {}
}
(function () {
    try {
        var saved = sessionStorage.getItem('ziba_stylist_tab');
        if (saved && document.getElementById('stylist-pane-' + saved)) switchStylistTab(saved);
    } catch (e) {}
})();
</script>
@endsection
