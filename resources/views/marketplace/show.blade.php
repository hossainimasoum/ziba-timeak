@extends('layouts.app')

@section('title', $provider->displayName())

@section('content')
@php
    $isSalon = $providerType === 'salon';
    $categoryKey = $isSalon ? $provider->category : $provider->specialty;
    $rating = $provider->averageRating();
    $reviews = $provider->visibleReviews;
    $services = $provider->activeServices;
    $bgImage = $isSalon
        ? ($provider->category === 'mens_barbershop' ? asset('images/salon-barber.jpg') : asset('images/salon-beauty.jpg'))
        : asset('images/stylist-mobile.jpg');
@endphp

<!-- Clean White / Soft-Gray Provider Split Hero (No Black Gradients) -->
<section class="bg-[#FAFAFA] border-b border-black/10 py-12">
    <div class="max-w-[1170px] mx-auto px-5 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-4">
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-[3px] border border-black/20 bg-white px-3 py-1 text-xs text-[#444444]">
                    {{ __('app.categories.' . $categoryKey) }}
                </span>
                <x-star-rating :rating="$rating" :count="$reviews->count()" />
            </div>
            <h1 class="text-[30px] sm:text-[35px] font-light text-[#0D0D0D] leading-tight">{{ $provider->displayName() }}</h1>
            <p class="text-sm text-[#666666]">
                <span class="text-[#0D0D0D] font-medium">{{ $provider->displayCity() }}</span>
                <span>•</span>
                @if($isSalon)
                    <span>{{ $provider->displayAddress() }}</span>
                @else
                    <span>{{ $provider->displayCoverageAreas() }} ({{ __('app.coverage_radius', ['km' => $provider->max_radius_km]) }})</span>
                @endif
            </p>
            <p class="text-xs text-[#666666]" dir="ltr">{{ $provider->phone }}</p>
            @if($summary = $provider->displayDescription())
                <p class="pt-1 text-sm font-light text-[#444444] leading-relaxed">{{ $summary }}</p>
            @endif

            <div class="pt-3">
                <div class="rounded-[3px] border border-black/15 bg-white p-4 text-xs space-y-2 max-w-lg">
                    @if($isSalon)
                        <div class="text-[#666666]">{{ __('app.opening_hours') }}: <span class="text-[#0D0D0D] font-medium">{{ $provider->opening_hours }}</span></div>
                    @else
                        <div class="text-[#666666]">{{ __('app.travel_fee_label') }}: <span class="text-[#0D0D0D] font-medium">{{ number_format((float) $provider->travel_fee) }}</span></div>
                        <div class="{{ $provider->is_available ? 'text-[#0D0D0D] font-medium' : 'text-[#777777]' }}">
                            {{ $provider->is_available ? __('app.available_now') : __('app.unavailable_now') }}
                        </div>
                    @endif
                    @if($provider->deposit_card_info)
                        <div class="pt-2 border-t border-black/10">
                            <div class="text-[#0D0D0D] font-medium mb-1">{{ __('app.deposit_instructions') }}</div>
                            <div class="text-[#555555] whitespace-pre-line leading-relaxed">{{ $provider->deposit_card_info }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="border border-black/12 rounded-[3px] bg-white p-3 shadow-[0_4px_18px_rgba(0,0,0,0.04)]">
                <div class="aspect-[16/10] overflow-hidden rounded-[2px]">
                    <img src="{{ $bgImage }}" alt="{{ $provider->displayName() }}" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

<div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-12 grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <!-- Services, Reviews & Report -->
    <div class="lg:col-span-2 space-y-8">
        <div class="rounded-[3px] border border-black/15 bg-white p-6 sm:p-8">
            <h2 class="text-2xl font-light text-[#0D0D0D] mb-6">{{ __('app.services_and_prices') }}</h2>
            <div class="divide-y divide-black/10">
                @forelse($services as $service)
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="text-base font-normal text-[#0D0D0D]">{{ $service->displayName() }}</div>
                            @if($service->displayDescription())
                                <p class="text-xs text-[#666666] mt-1">{{ $service->displayDescription() }}</p>
                            @endif
                            <span class="inline-block mt-1.5 text-xs text-[#777777]">{{ __('app.duration_mins', ['mins' => $service->duration_minutes]) }}</span>
                        </div>
                        <div class="flex items-center gap-4 text-xs sm:text-end">
                            <div>
                                <div class="text-[#666666]">{{ __('app.price_label') }}</div>
                                <div class="text-sm font-medium text-[#0D0D0D]">{{ number_format((float) $service->price) }}</div>
                            </div>
                            <div class="rounded-[3px] border border-black/15 bg-[#F6F6F6] px-3.5 py-2">
                                <div class="text-[#666666]">{{ __('app.deposit_label') }}</div>
                                <div class="font-medium text-[#0D0D0D]">{{ number_format((float) $service->deposit_amount) }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-[#666666] py-4">{{ __('app.no_providers_found') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Reviews -->
        <div class="rounded-[3px] border border-black/15 bg-white p-6 sm:p-8">
            <h2 class="text-2xl font-light text-[#0D0D0D] mb-6">{{ __('app.client_reviews') }}</h2>
            <div class="space-y-4">
                @forelse($reviews as $review)
                    <div class="rounded-[3px] bg-[#FAFAFA] p-4 border border-black/10">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-medium text-sm text-[#0D0D0D]">{{ $review->customer->name }}</span>
                            <x-star-rating :rating="$review->rating" />
                        </div>
                        @if($review->comment)
                            <p class="mt-2 text-sm font-light text-[#444444]">{{ $review->comment }}</p>
                        @endif
                        <div class="mt-2 text-[11px] text-[#888888]">{{ $review->created_at->format('Y-m-d') }}</div>
                    </div>
                @empty
                    <p class="text-sm text-[#666666]">{{ __('app.no_reviews_yet') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Report Form -->
        @auth
            <div class="rounded-[3px] border border-black/15 bg-white p-6">
                <h3 class="text-base font-light text-[#0D0D0D] mb-3">{{ __('app.report_provider') }}</h3>
                <form method="POST" action="{{ route('reports.store') }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="reportable_type" value="{{ $providerType }}">
                    <input type="hidden" name="reportable_id" value="{{ $provider->id }}">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="reason" required placeholder="{{ __('app.report_reason') }}" class="vand-input px-3.5 py-2.5 text-sm">
                        <input type="text" name="details" required placeholder="{{ __('app.report_details') }}" class="vand-input px-3.5 py-2.5 text-sm">
                    </div>
                    <button type="submit" class="rounded-[3px] border border-black/25 bg-transparent px-4 py-2 text-xs text-[#0D0D0D] hover:bg-black/5 transition">
                        {{ __('app.submit_report') }}
                    </button>
                </form>
            </div>
        @endauth
    </div>

    <!-- Sticky Booking Form -->
    <div class="rounded-[3px] border border-black/20 bg-[#FAFAFA] p-6 sm:p-7 lg:sticky lg:top-8">
        <h2 class="text-2xl font-light text-[#0D0D0D] mb-5">{{ __('app.book_appointment') }}</h2>

        @guest
            <p class="text-sm text-[#666666] mb-5 leading-relaxed">{{ __('app.login_to_book') }}</p>
            <a href="{{ route('login') }}" class="flex items-center justify-center w-full h-[45px] rounded-[3px] bg-[#0D0D0D] text-sm font-normal text-white hover:bg-[#444444] transition">
                {{ __('app.nav_login') }}
            </a>
        @else
            @if(auth()->user()->role !== 'customer')
                <p class="text-sm text-[#444444] bg-white rounded-[3px] p-4 border border-black/15">
                    {{ __('app.only_customers_can_book') }}
                </p>
            @else
                <form method="POST" action="{{ route('customer.bookings.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="provider_type" value="{{ $providerType }}">
                    <input type="hidden" name="provider_id" value="{{ $provider->id }}">

                    <div>
                        <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.select_service') }}</label>
                        <select name="service_id" required class="w-full vand-input px-3.5 py-2.5 text-sm">
                            @foreach($services as $service)
                                <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                                    {{ $service->displayName() }} — {{ number_format((float) $service->price) }} ({{ __('app.deposit_label') }}: {{ number_format((float) $service->deposit_amount) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.appointment_datetime') }}</label>
                        <input type="datetime-local" name="appointment_at"
                               value="{{ old('appointment_at', now()->addDay()->setTime(14, 0)->format('Y-m-d\TH:i')) }}" required dir="ltr"
                               class="w-full vand-input px-3.5 py-2.5 text-sm">
                    </div>

                    @if(! $isSalon)
                        <div>
                            <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.your_address_mobile') }}</label>
                            <textarea name="customer_address" rows="2" required class="w-full vand-input px-3.5 py-2 text-sm">{{ old('customer_address') }}</textarea>
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs text-[#555555] mb-1.5">{{ __('app.notes_optional') }}</label>
                        <textarea name="customer_notes" rows="2" class="w-full vand-input px-3.5 py-2 text-sm">{{ old('customer_notes') }}</textarea>
                    </div>

                    <div class="rounded-[3px] bg-white border border-black/15 p-4 space-y-3">
                        <div class="text-xs font-medium text-[#0D0D0D]">{{ __('app.submit_deposit_title') }}</div>
                        <div>
                            <label class="block text-[11px] text-[#666666] mb-1">{{ __('app.deposit_reference_label') }}</label>
                            <input type="text" name="deposit_reference" value="{{ old('deposit_reference') }}" dir="ltr" class="w-full vand-input px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] text-[#666666] mb-1">{{ __('app.deposit_receipt_note_label') }}</label>
                            <input type="text" name="deposit_receipt_note" value="{{ old('deposit_receipt_note') }}" class="w-full vand-input px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] text-[#666666] mb-1">{{ __('app.deposit_receipt_file_label') }}</label>
                            <input type="file" name="deposit_receipt" accept=".jpg,.jpeg,.png,.webp,.pdf" class="w-full text-xs text-[#666666]">
                        </div>
                    </div>

                    <button type="submit" class="w-full h-[45px] rounded-[3px] bg-[#0D0D0D] text-sm font-normal text-white hover:bg-[#444444] transition">
                        {{ __('app.submit_booking') }}
                    </button>
                </form>
            @endif
        @endguest
    </div>
</div>
@endsection
