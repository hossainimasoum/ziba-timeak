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

    <!-- TAB 1: Salon Profile (Compact Summary + Edit Profile Toggle) -->
    <div id="salon-pane-profile" class="card pad">
        <div class="flex flex-wrap items-center justify-between gap-3" style="margin-bottom:12px">
            <h2 class="big">{{ __('app.salon_info_tab') }}</h2>
            @if($salon)
                <button type="button" onclick="toggleSalonEditBox()" id="salonEditToggleBtn" class="btn s tap">
                    {{ $isRtl ? 'ویرایش اطلاعات سالن' : 'Edit Salon Profile' }}
                </button>
            @endif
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
            </div>
        @else
            <p class="mute sm" style="margin-bottom:14px">{{ __('app.create_salon_prompt') }}</p>
        @endif

        <div id="salonEditFormBox" class="{{ (! $salon || $errors->any()) ? '' : 'hidden' }}" style="margin-top:16px">
            @if($salon)
                <div class="hr" style="margin-bottom:16px"></div>
            @endif
            <form method="POST" action="{{ route('salon.profile.save') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="l">{{ __('app.name_en') }}</label>
                <input type="text" name="name_en" value="{{ old('name_en', $salon?->name_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.name_fa') }}</label>
                <input type="text" name="name_fa" value="{{ old('name_fa', $salon?->name_fa) }}" required dir="rtl" data-persian-field class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.category_label') }}</label>
                <select name="category" required class="inp">
                    @foreach(\App\Models\Salon::CATEGORIES as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $salon?->category) === $cat)>{{ __('app.categories.' . $cat) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="l">{{ __('app.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $salon?->phone ?? auth()->user()->phone) }}" required dir="ltr" class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.city_en') }}</label>
                <input type="text" name="city_en" value="{{ old('city_en', $salon?->city_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.city_fa') }}</label>
                <input type="text" name="city_fa" value="{{ old('city_fa', $salon?->city_fa) }}" required dir="rtl" data-persian-field class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.address_en') }}</label>
                <input type="text" name="address_en" value="{{ old('address_en', $salon?->address_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.address_fa') }}</label>
                <input type="text" name="address_fa" value="{{ old('address_fa', $salon?->address_fa) }}" required dir="rtl" data-persian-field class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.opening_hours') }}</label>
                <input type="text" name="opening_hours" value="{{ old('opening_hours', $salon?->opening_hours ?? '09:00 - 21:00') }}" required dir="ltr" class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.deposit_card_info_label') }}</label>
                <input type="text" name="deposit_card_info" value="{{ old('deposit_card_info', $salon?->deposit_card_info) }}" class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.description_en') }}</label>
                <textarea name="description_en" rows="2" class="inp">{{ old('description_en', $salon?->description_en) }}</textarea>
            </div>
            <div>
                <label class="l">{{ __('app.description_fa') }}</label>
                <textarea name="description_fa" rows="2" dir="rtl" data-persian-field class="inp">{{ old('description_fa', $salon?->description_fa) }}</textarea>
            </div>
            <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                @if($salon)
                    <button type="button" onclick="toggleSalonEditBox()" class="btn ghost s">{{ $isRtl ? 'بستن' : 'Cancel' }}</button>
                @endif
                <button type="submit" class="btn s">{{ __('app.save_profile') }}</button>
            </div>
        </form>
        </div>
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
function toggleSalonEditBox() {
    var box = document.getElementById('salonEditFormBox');
    if (!box) return;
    var opening = box.classList.contains('hidden');
    box.classList.toggle('hidden');
    if (opening) box.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
function switchSalonTab(tab) {
    ['profile', 'services', 'gallery', 'blocks', 'appointments', 'customers'].forEach(function (k) {
        var pane = document.getElementById('salon-pane-' + k);
        var btn = document.querySelector('[data-ptab="' + k + '"]');
        if (pane) pane.classList.toggle('hidden', k !== tab);
        if (btn) btn.classList.toggle('on', k === tab);
    });
    try { sessionStorage.setItem('ziba_salon_tab', tab); } catch (e) {}
}
(function () {
    try {
        var saved = sessionStorage.getItem('ziba_salon_tab');
        if (saved && document.getElementById('salon-pane-' + saved)) switchSalonTab(saved);
    } catch (e) {}
})();
</script>
@endsection
