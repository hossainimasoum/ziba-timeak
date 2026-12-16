@extends('layouts.app')

@section('title', $provider->displayName())

@section('content')
@php
    $isSalon = $providerType === 'salon';
    $categoryKey = $isSalon ? $provider->category : $provider->specialty;
    $rating = $provider->averageRating();
    $reviews = $provider->visibleReviews;
    $services = $provider->activeServices;
    $photos = $provider->photos;
    $bgImage = $photos->first()
        ? route('photos.show', $photos->first())
        : ($isSalon
            ? match ($provider->category) {
                'mens_barbershop' => asset('images/salon-barber.jpg'),
                'womens_salon' => asset('images/salon-beauty.jpg'),
                default => asset('images/salon-unisex.jpg'),
            }
            : match ($provider->specialty) {
                'mens_barber' => asset('images/barber-portrait.jpg'),
                'womens_stylist' => asset('images/stylist-portrait.jpg'),
                default => asset('images/stylist-mobile.jpg'),
            });
@endphp

<!-- Clean Split Provider Hero -->
<section class="v-surface-alt border-b v-border py-12">
    <div class="max-w-[1170px] mx-auto px-5 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-4">
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-[3px] border v-border v-surface px-3 py-1 text-xs v-text-secondary">
                    {{ __('app.categories.' . $categoryKey) }}
                </span>
                <x-star-rating :rating="$rating" :count="$reviews->count()" />
            </div>
            <h1 class="text-[30px] sm:text-[35px] font-light v-text leading-tight">{{ $provider->displayName() }}</h1>
            <p class="text-sm v-muted">
                <span class="v-text font-medium">{{ $provider->displayCity() }}</span>
                <span>•</span>
                @if($isSalon)
                    <span>{{ $provider->displayAddress() }}</span>
                @else
                    <span>{{ $provider->displayCoverageAreas() }} ({{ __('app.coverage_radius', ['km' => $provider->max_radius_km]) }})</span>
                @endif
            </p>
            <p class="text-xs v-muted" dir="ltr">{{ $provider->phone }}</p>
            @if($summary = $provider->displayDescription())
                <p class="pt-1 text-sm font-light v-text-secondary leading-relaxed">{{ $summary }}</p>
            @endif

            <div class="pt-3">
                <div class="v-card p-4 text-xs space-y-2 max-w-lg">
                    @if($isSalon)
                        <div class="v-muted">{{ __('app.opening_hours') }}: <span class="v-text font-medium">{{ $provider->opening_hours }}</span></div>
                    @else
                        <div class="v-muted">{{ __('app.travel_fee_label') }}: <span class="v-text font-medium">{{ number_format((float) $provider->travel_fee) }} {{ __('app.currency') }}</span></div>
                        <div class="{{ $provider->is_available ? 'v-text font-medium' : 'v-subtle' }}">
                            {{ $provider->is_available ? __('app.available_now') : __('app.unavailable_now') }}
                        </div>
                    @endif
                    @if($provider->deposit_card_info)
                        <div class="pt-2 border-t v-border">
                            <div class="v-text font-medium mb-1">{{ __('app.deposit_instructions') }}</div>
                            <div class="v-text-secondary whitespace-pre-line leading-relaxed">{{ $provider->deposit_card_info }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="v-card p-3">
                <div class="aspect-[16/10] overflow-hidden rounded-[2px]">
                    <img src="{{ $bgImage }}" alt="{{ $provider->displayName() }}" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

<div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-12 grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <div class="lg:col-span-2 space-y-8">
        <div class="v-card p-6 sm:p-8">
            <h2 class="text-2xl font-light v-text mb-6">{{ __('app.services_and_prices') }}</h2>
            <div class="divide-y divide-black/10">
                @forelse($services as $service)
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b v-border last:border-b-0">
                        <div>
                            <div class="text-base font-normal v-text">{{ $service->displayName() }}</div>
                            @if($service->displayDescription())
                                <p class="text-xs v-muted mt-1">{{ $service->displayDescription() }}</p>
                            @endif
                            <span class="inline-block mt-1.5 text-xs v-subtle">{{ __('app.duration_mins', ['mins' => $service->duration_minutes]) }}</span>
                        </div>
                        <div class="flex items-center gap-4 text-xs sm:text-end">
                            <div>
                                <div class="v-muted">{{ __('app.price_label') }}</div>
                                <div class="text-sm font-medium v-text">{{ number_format((float) $service->price) }} {{ __('app.currency') }}</div>
                            </div>
                            <div class="rounded-[3px] border v-border v-surface-band px-3.5 py-2">
                                <div class="v-muted">{{ __('app.deposit_label') }}</div>
                                <div class="font-medium v-text">{{ number_format((float) $service->deposit_amount) }} {{ __('app.currency') }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm v-muted py-4">{{ __('app.no_providers_found') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Portfolio Work Gallery -->
        @if($photos->isNotEmpty())
            <div class="v-card p-6 sm:p-8">
                <h2 class="text-2xl font-light v-text mb-5">{{ __('app.portfolio_gallery_title') }}</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($photos as $photo)
                        <figure class="rounded-[3px] border v-border v-surface-alt p-2">
                            <div class="aspect-[4/3] overflow-hidden rounded-[2px]">
                                <img src="{{ route('photos.show', $photo) }}" alt="{{ $photo->displayCaption() }}" class="w-full h-full object-cover">
                            </div>
                            @if($photo->displayCaption())
                                <figcaption class="mt-2 px-1 text-xs v-muted truncate">{{ $photo->displayCaption() }}</figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Reviews -->
        <div class="v-card p-6 sm:p-8">
            <h2 class="text-2xl font-light v-text mb-6">{{ __('app.client_reviews') }}</h2>
            <div class="space-y-4">
                @forelse($reviews as $review)
                    <div class="rounded-[3px] v-surface-alt p-4 border v-border">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-medium text-sm v-text">{{ $review->customer->name }}</span>
                            <x-star-rating :rating="$review->rating" />
                        </div>
                        @if($review->comment)
                            <p class="mt-2 text-sm font-light v-text-secondary">{{ $review->comment }}</p>
                        @endif
                        <div class="mt-2 text-[11px] v-subtle">{{ $review->created_at->format('Y-m-d') }}</div>
                    </div>
                @empty
                    <p class="text-sm v-muted">{{ __('app.no_reviews_yet') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Report Form -->
        @auth
            <div class="v-card p-6">
                <h3 class="text-base font-light v-text mb-3">{{ __('app.report_provider') }}</h3>
                <form method="POST" action="{{ route('reports.store') }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="reportable_type" value="{{ $providerType }}">
                    <input type="hidden" name="reportable_id" value="{{ $provider->id }}">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="reason" required placeholder="{{ __('app.report_reason') }}" class="vand-input px-3.5 py-2.5 text-sm">
                        <input type="text" name="details" required placeholder="{{ __('app.report_details') }}" class="vand-input px-3.5 py-2.5 text-sm">
                    </div>
                    <button type="submit" class="v-btn-outline px-4 py-2 text-xs">
                        {{ __('app.submit_report') }}
                    </button>
                </form>
            </div>
        @endauth
    </div>

    <!-- Sticky Booking Form -->
    <div class="rounded-[3px] border v-border-strong v-surface-alt p-6 sm:p-7 lg:sticky lg:top-8">
        <h2 class="text-2xl font-light v-text mb-5">{{ __('app.book_appointment') }}</h2>

        @guest
            <p class="text-sm v-muted mb-5 leading-relaxed">{{ __('app.login_to_book') }}</p>
            <a href="{{ route('login') }}" class="flex items-center justify-center w-full h-[45px] v-btn-primary text-sm font-normal">
                {{ __('app.nav_login') }}
            </a>
        @else
            @if(auth()->user()->role !== 'customer')
                <p class="text-sm v-text-secondary v-surface rounded-[3px] p-4 border v-border">
                    {{ __('app.only_customers_can_book') }}
                </p>
            @else
                <form method="POST" action="{{ route('customer.bookings.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="provider_type" value="{{ $providerType }}">
                    <input type="hidden" name="provider_id" value="{{ $provider->id }}">

                    <div>
                        <label class="block text-xs v-muted mb-1.5">{{ __('app.select_service') }}</label>
                        <select id="booking-service-select" name="service_id" required class="w-full vand-input px-3.5 py-2.5 text-sm">
                            @foreach($services as $service)
                                <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                                    {{ $service->displayName() }} — {{ number_format((float) $service->price) }} {{ __('app.currency') }} ({{ __('app.deposit_label') }}: {{ number_format((float) $service->deposit_amount) }} {{ __('app.currency') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Smart Time-Slot Picker -->
                    <div class="space-y-2.5">
                        <div>
                            <label class="block text-xs v-muted mb-1.5">{{ __('app.pick_date_label') }}</label>
                            <input type="date" id="booking-date-picker"
                                   value="{{ old('appointment_date', now()->addDay()->format('Y-m-d')) }}"
                                   min="{{ now()->format('Y-m-d') }}" dir="ltr"
                                   class="w-full vand-input px-3.5 py-2.5 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs v-muted mb-1.5">{{ __('app.available_slots_label') }}</label>
                            <div id="slot-buttons-grid" class="grid grid-cols-3 gap-2"></div>
                            <input type="hidden" id="booking-appointment-at" name="appointment_at"
                                   value="{{ old('appointment_at', now()->addDay()->setTime(14, 0)->format('Y-m-d\TH:i')) }}" required>
                            <p id="selected-slot-preview" class="mt-1.5 text-[11px] v-muted" dir="ltr"></p>
                        </div>
                    </div>

                    @if(! $isSalon)
                        <div>
                            <label class="block text-xs v-muted mb-1.5">{{ __('app.your_address_mobile') }}</label>
                            <textarea name="customer_address" rows="2" required class="w-full vand-input px-3.5 py-2 text-sm">{{ old('customer_address') }}</textarea>
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs v-muted mb-1.5">{{ __('app.notes_optional') }}</label>
                        <textarea name="customer_notes" rows="2" class="w-full vand-input px-3.5 py-2 text-sm">{{ old('customer_notes') }}</textarea>
                    </div>

                    <div class="rounded-[3px] v-surface border v-border p-4 space-y-3">
                        <div class="text-xs font-medium v-text">{{ __('app.submit_deposit_title') }}</div>
                        <div>
                            <label class="block text-[11px] v-muted mb-1">{{ __('app.deposit_reference_label') }}</label>
                            <input type="text" name="deposit_reference" value="{{ old('deposit_reference') }}" dir="ltr" class="w-full vand-input px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] v-muted mb-1">{{ __('app.deposit_receipt_note_label') }}</label>
                            <input type="text" name="deposit_receipt_note" value="{{ old('deposit_receipt_note') }}" class="w-full vand-input px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] v-muted mb-1">{{ __('app.deposit_receipt_file_label') }}</label>
                            <input type="file" name="deposit_receipt" accept=".jpg,.jpeg,.png,.webp,.pdf" class="w-full text-xs v-muted">
                        </div>
                    </div>

                    <button type="submit" class="w-full h-[45px] v-btn-primary text-sm font-normal">
                        {{ __('app.submit_booking') }}
                    </button>
                </form>
            @endif
        @endguest
    </div>
</div>

@if(auth()->check() && auth()->user()->role === 'customer')
<script>
(function () {
    const dateInput = document.getElementById('booking-date-picker');
    const serviceSelect = document.getElementById('booking-service-select');
    const grid = document.getElementById('slot-buttons-grid');
    const hiddenInput = document.getElementById('booking-appointment-at');
    const preview = document.getElementById('selected-slot-preview');
    if (!dateInput || !grid || !hiddenInput) return;

    const endpoint = @json(route('providers.slots', ['type' => $providerType, 'id' => $provider->id]));

    async function loadSlots() {
        const date = dateInput.value;
        const serviceId = serviceSelect ? serviceSelect.value : '';
        if (!date) return;

        grid.innerHTML = '<span class="col-span-3 text-xs v-muted">...</span>';
        try {
            const res = await fetch(`${endpoint}?date=${encodeURIComponent(date)}&service_id=${encodeURIComponent(serviceId)}`);
            const data = await res.json();
            grid.innerHTML = '';

            let selectedApplied = false;
            (data.slots || []).forEach(function (slot) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = slot.time;
                btn.disabled = !slot.available;
                btn.className = slot.available
                    ? 'rounded-[3px] border v-border v-surface py-1.5 text-xs v-text hover:opacity-80 transition'
                    : 'rounded-[3px] border v-border v-surface-band py-1.5 text-xs v-subtle line-through opacity-50 cursor-not-allowed';

                if (slot.available && (!selectedApplied || hiddenInput.value === slot.datetime)) {
                    selectSlot(btn, slot.datetime);
                    selectedApplied = true;
                }

                btn.addEventListener('click', function () {
                    if (!slot.available) return;
                    grid.querySelectorAll('button').forEach(function (b) {
                        b.classList.remove('v-btn-primary');
                    });
                    selectSlot(btn, slot.datetime);
                });

                grid.appendChild(btn);
            });

            if (!selectedApplied && (data.slots || []).length === 0) {
                grid.innerHTML = '<span class="col-span-3 text-xs v-muted">{{ __("app.no_slots_available") }}</span>';
            }
        } catch (e) {
            grid.innerHTML = '';
        }
    }

    function selectSlot(btn, datetime) {
        btn.classList.add('v-btn-primary');
        hiddenInput.value = datetime;
        if (preview) preview.textContent = datetime.replace('T', ' ');
    }

    dateInput.addEventListener('change', loadSlots);
    if (serviceSelect) serviceSelect.addEventListener('change', loadSlots);
    loadSlots();
})();
</script>
@endif
@endsection
