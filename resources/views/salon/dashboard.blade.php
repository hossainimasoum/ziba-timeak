@extends('layouts.app')

@section('title', __('app.salon_dashboard_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'fa'; @endphp
<div class="wrap" style="padding-top:20px;padding-bottom:90px;">
    <div class="hdr" style="border-bottom:1px solid var(--line);margin-bottom:16px;">
        <div>
            <h1>{{ __('app.salon_dashboard_title') }}</h1>
            @if($salon)
                <div class="meta" style="margin-top:6px">
                    <x-status-badge :status="$salon->status" />
                    @if($salon->admin_note)
                        <span class="mute sm">{{ $salon->admin_note }}</span>
                    @endif
                </div>
            @endif
        </div>
        @if($salon && $salon->status === 'approved')
            <a href="{{ route('salons.show', $salon->slug) }}" class="btn ghost s">{{ __('app.view_public_listing_btn') }}</a>
        @endif
    </div>

    @if($salon && $salon->status === 'pending')
        <div class="row" style="border-color:var(--warn);margin-bottom:18px;">
            <span class="sm">⏳ {{ __('app.pending_approval_banner') }}</span>
        </div>
    @elseif($salon && $salon->status === 'approved')
        <div class="row" style="border-color:var(--ok);margin-bottom:18px;">
            <span class="grow sm">✓ {{ __('app.approved_live_banner') }}</span>
            <a href="{{ route('salons.show', $salon->slug) }}" class="lnk">{{ __('app.view_public_listing_btn') }}</a>
        </div>
    @endif

    <div class="statg">
        <div class="card stat"><span class="mute sm">{{ __('app.total_bookings') }}</span><b>{{ $stats['total'] }}</b></div>
        <div class="card stat"><span class="mute sm">{{ __('app.pending_confirmations') }}</span><b>{{ $stats['awaiting'] }}</b></div>
        <div class="card stat"><span class="mute sm">{{ __('app.confirmed_bookings') }}</span><b>{{ $stats['confirmed'] }}</b></div>
        <div class="card stat"><span class="mute sm">{{ __('app.completed_bookings') }}</span><b>{{ $stats['completed'] }}</b></div>
    </div>

    <!-- Horizontal Sub-Menu Tabs (Instead of Long Vertical Stack) -->
    <div class="panel-tabs" role="tablist">
        <button type="button" data-ptab="profile" onclick="switchSalonTab('profile')" class="on">{{ __('app.salon_info_tab') }}</button>
        @if($salon)
            <button type="button" data-ptab="services" onclick="switchSalonTab('services')">{{ __('app.salon_services_tab') }} ({{ $services->count() }})</button>
            <button type="button" data-ptab="gallery" onclick="switchSalonTab('gallery')">{{ __('app.portfolio_gallery_title') }} ({{ $photos->count() }})</button>
            <button type="button" data-ptab="blocks" onclick="switchSalonTab('blocks')">{{ $isRtl ? 'برنامه کاری' : 'Working Schedule' }}</button>
            <button type="button" data-ptab="appointments" onclick="switchSalonTab('appointments')">{{ __('app.salon_appointments_tab') }} ({{ $bookings->count() }})</button>
            <button type="button" data-ptab="customers" onclick="switchSalonTab('customers')">{{ __('app.salon_customers_tab') }}</button>
        @endif
    </div>

    <!-- TAB 1: Salon Profile (Strictly Read-Only Summary -> Separate Edit Page) -->
    <div id="salon-pane-profile" class="card pad">
        <div class="flex flex-wrap items-center justify-between gap-3" style="margin-bottom:12px">
            <h2 class="big">{{ __('app.salon_info_tab') }}</h2>
            <a href="{{ route('salon.profile.edit') }}" class="btn s tap">
                {{ $salon ? ($isRtl ? 'ویرایش اطلاعات سالن' : 'Edit Salon Profile') : ($isRtl ? 'تکمیل اطلاعات سالن' : 'Set Up Salon Profile') }}
            </a>
        </div>

        @if($salon)
            <div id="salonSummaryBox" class="grid grid-cols-1 sm:grid-cols-2 gap-3" style="padding:4px 0">
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ $isRtl ? 'نام سالن' : 'Salon Name' }}</div>
                        <div class="b">{{ $salon->displayName() }}</div>
                    </div>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ __('app.category_label') }}</div>
                        <div class="b">{{ __('app.categories.' . $salon->category) }}</div>
                    </div>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ $isRtl ? 'شهر و آدرس' : 'City & Address' }}</div>
                        <div class="b">{{ $salon->displayCity() }} — {{ $salon->displayAddress() }}</div>
                    </div>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ __('app.phone') }} • {{ __('app.opening_hours') }}</div>
                        <div class="b" dir="ltr">{{ $salon->phone }} • {{ $salon->opening_hours }}</div>
                    </div>
                </div>
                @if($salon->deposit_card_info)
                    <div class="row sm:col-span-2" style="margin-bottom:0">
                        <div class="grow">
                            <div class="mute sm">{{ __('app.deposit_card_info_label') }}</div>
                            <div class="sm">{{ $salon->deposit_card_info }}</div>
                        </div>
                    </div>
                @endif
            </div>
        @else
            <p class="mute sm">{{ __('app.create_salon_prompt') }}</p>
        @endif
    </div>

    @if($salon)
        <div id="salon-pane-services" class="hidden">
            @include('partials.service-manager', [
                'services' => $services,
                'storeRoute' => route('salon.services.store'),
                'updateRouteName' => 'salon.services.update',
                'deleteRouteName' => 'salon.services.delete',
            ])
        </div>

        <div id="salon-pane-gallery" class="hidden">
            @include('partials.photo-gallery-manager', [
                'photos' => $photos,
                'storeRoute' => route('salon.photos.store'),
                'deleteRouteName' => 'salon.photos.delete',
            ])
        </div>

        <div id="salon-pane-blocks" class="hidden">
            @include('partials.time-blocks-manager', [
                'provider' => $salon,
                'scheduleRoute' => route('salon.schedule.save'),
                'timeBlocks' => $timeBlocks,
                'storeRoute' => route('salon.time_blocks.store'),
                'deleteRouteName' => 'salon.time_blocks.delete',
            ])
        </div>

        <div id="salon-pane-appointments" class="hidden">
            @include('partials.booking-manager', [
                'bookings' => $bookings,
                'statusRouteName' => 'salon.bookings.status',
            ])
        </div>

        <div id="salon-pane-customers" class="hidden card pad">
            <h2 class="big" style="margin-bottom:14px">{{ __('app.salon_customers_tab') }}</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-start">
                    <thead style="border-bottom:1px solid var(--line)" class="sm mute">
                        <tr>
                            <th class="py-3 text-start">{{ __('app.customer_name') }}</th>
                            <th class="py-3 text-start">{{ __('app.phone') }}</th>
                            <th class="py-3 text-start">{{ __('app.email') }}</th>
                            <th class="py-3 text-start">{{ __('app.bookings_history') }}</th>
                            <th class="py-3 text-start">{{ __('app.last_visit') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $entry)
                            <tr style="border-bottom:1px solid var(--line)">
                                <td class="py-3 b">{{ $entry['customer']?->name }}</td>
                                <td class="py-3 mute" dir="ltr">{{ $entry['customer']?->phone }}</td>
                                <td class="py-3 mute" dir="ltr">{{ $entry['customer']?->email }}</td>
                                <td class="py-3">{{ $entry['count'] }}</td>
                                <td class="py-3 mute" dir="ltr">{{ $entry['latest_at']?->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty">{{ __('app.no_bookings_yet') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<script>
function switchSalonTab(tab) {
    ['profile', 'services', 'gallery', 'blocks', 'appointments', 'customers'].forEach(function (k) {
        var pane = document.getElementById('salon-pane-' + k);
        var btn = document.querySelector('[data-ptab="' + k + '"]');
        if (pane) pane.classList.toggle('hidden', k !== tab);
        if (btn) btn.classList.toggle('on', k === tab);
    });
    try { sessionStorage.setItem('nobatino_salon_tab', tab); } catch (e) {}
}
(function () {
    try {
        var params = new URLSearchParams(window.location.search);
        var qTab = params.get('tab');
        var saved = qTab || sessionStorage.getItem('nobatino_salon_tab');
        if (saved && document.getElementById('salon-pane-' + saved)) switchSalonTab(saved);
    } catch (e) {}
})();
</script>
@endsection
