@extends('layouts.app')

@section('title', $provider->displayName())

@section('content')
@php
    $isSalon = $providerType === 'salon';
    $categoryKey = $isSalon ? $provider->category : $provider->specialty;
    $rating = $provider->averageRating();
    $reviews = $provider->visibleReviews;
    $services = $provider->activeServices;
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">
    <!-- Provider Header -->
    <div class="rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="rounded-full bg-sand px-3 py-1 text-xs font-semibold text-amber-900">
                        {{ __('app.categories.' . $categoryKey) }}
                    </span>
                    <x-star-rating :rating="$rating" :count="$reviews->count()" />
                </div>
                <h1 class="text-3xl font-bold text-espresso">{{ $provider->displayName() }}</h1>
                <p class="mt-2 text-sm text-stone-600">
                    <span class="font-semibold">{{ $provider->displayCity() }}</span>
                    <span>•</span>
                    @if($isSalon)
                        <span>{{ $provider->displayAddress() }}</span>
                    @else
                        <span>{{ $provider->displayCoverageAreas() }} ({{ __('app.coverage_radius', ['km' => $provider->max_radius_km]) }})</span>
                    @endif
                </p>
                <p class="mt-1 text-xs text-stone-500" dir="ltr">📞 {{ $provider->phone }}</p>
            </div>

            <div class="rounded-2xl bg-sand/70 border border-amber-200 p-4 text-xs space-y-1.5 min-w-[240px]">
                @if($isSalon)
                    <div><span class="font-semibold text-espresso">{{ __('app.opening_hours') }}:</span> {{ $provider->opening_hours }}</div>
                @else
                    <div><span class="font-semibold text-espresso">{{ __('app.travel_fee_label') }}:</span> {{ number_format((float) $provider->travel_fee) }}</div>
                    <div class="font-semibold {{ $provider->is_available ? 'text-emerald-700' : 'text-rose-700' }}">
                        {{ $provider->is_available ? __('app.available_now') : __('app.unavailable_now') }}
                    </div>
                @endif
                @if($provider->deposit_card_info)
                    <div class="pt-2 border-t border-amber-200/80">
                        <div class="font-semibold text-amber-900 mb-0.5">{{ __('app.deposit_instructions') }}:</div>
                        <div class="text-stone-700 whitespace-pre-line">{{ $provider->deposit_card_info }}</div>
                    </div>
                @endif
            </div>
        </div>

        @if(($isSalon ? $provider->displayDescription() : $provider->displayBio()))
            <p class="mt-5 text-sm text-stone-700 leading-relaxed border-t border-stone-100 pt-4">
                {{ $isSalon ? $provider->displayDescription() : $provider->displayBio() }}
            </p>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Left 2 Columns: Services & Reviews -->
        <div class="lg:col-span-2 space-y-8">
            <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-espresso mb-4">{{ __('app.services_and_prices') }}</h2>
                <div class="divide-y divide-stone-100">
                    @forelse($services as $service)
                        <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-espresso">{{ $service->displayName() }}</div>
                                @if($service->displayDescription())
                                    <p class="text-xs text-stone-500 mt-0.5">{{ $service->displayDescription() }}</p>
                                @endif
                                <span class="inline-block mt-1 text-xs text-stone-500">⏱ {{ __('app.duration_mins', ['mins' => $service->duration_minutes]) }}</span>
                            </div>
                            <div class="flex items-center gap-4 text-xs sm:text-end">
                                <div>
                                    <div class="text-stone-500">{{ __('app.price_label') }}</div>
                                    <div class="text-sm font-bold text-espresso">{{ number_format((float) $service->price) }}</div>
                                </div>
                                <div class="rounded-xl bg-amber-50 border border-amber-200 px-3 py-1.5">
                                    <div class="text-amber-800">{{ __('app.deposit_label') }}</div>
                                    <div class="font-bold text-amber-900">{{ number_format((float) $service->deposit_amount) }}</div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-stone-500 py-4">{{ __('app.no_providers_found') }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Reviews -->
            <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-espresso mb-4">{{ __('app.client_reviews') }}</h2>
                <div class="space-y-4">
                    @forelse($reviews as $review)
                        <div class="rounded-2xl bg-ivory p-4 border border-stone-200/70">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-sm text-espresso">{{ $review->customer->name }}</span>
                                <x-star-rating :rating="$review->rating" />
                            </div>
                            @if($review->comment)
                                <p class="mt-2 text-sm text-stone-700">{{ $review->comment }}</p>
                            @endif
                            <div class="mt-2 text-[11px] text-stone-400">{{ $review->created_at->format('Y-m-d') }}</div>
                        </div>
                    @empty
                        <p class="text-sm text-stone-500">{{ __('app.no_reviews_yet') }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Report Form -->
            @auth
                <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                    <h3 class="text-base font-bold text-espresso mb-3">{{ __('app.report_provider') }}</h3>
                    <form method="POST" action="{{ route('reports.store') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="reportable_type" value="{{ $providerType }}">
                        <input type="hidden" name="reportable_id" value="{{ $provider->id }}">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="reason" required placeholder="{{ __('app.report_reason') }}"
                                   class="rounded-xl border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-600 focus:outline-none">
                            <input type="text" name="details" required placeholder="{{ __('app.report_details') }}"
                                   class="rounded-xl border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-600 focus:outline-none">
                        </div>
                        <button type="submit" class="rounded-xl border border-rose-300 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-800 hover:bg-rose-100 transition">
                            {{ __('app.submit_report') }}
                        </button>
                    </form>
                </div>
            @endauth
        </div>

        <!-- Right Column: Booking Form -->
        <div class="rounded-3xl border border-amber-200 bg-white p-6 shadow-md lg:sticky lg:top-24">
            <h2 class="text-xl font-bold text-espresso mb-4">{{ __('app.book_appointment') }}</h2>

            @guest
                <p class="text-sm text-stone-600 mb-4">{{ __('app.login_to_book') }}</p>
                <a href="{{ route('login') }}" class="block w-full text-center rounded-xl bg-espresso py-3 text-sm font-semibold text-white hover:bg-amber-900 transition">
                    {{ __('app.nav_login') }}
                </a>
            @else
                @if(auth()->user()->role !== 'customer')
                    <p class="text-sm text-amber-800 bg-amber-50 rounded-xl p-3 border border-amber-200">
                        {{ __('app.only_customers_can_book') }}
                    </p>
                @else
                    <form method="POST" action="{{ route('customer.bookings.store') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="hidden" name="provider_type" value="{{ $providerType }}">
                        <input type="hidden" name="provider_id" value="{{ $provider->id }}">

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.select_service') }}</label>
                            <select name="service_id" required class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none">
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                                        {{ $service->displayName() }} — {{ number_format((float) $service->price) }} ({{ __('app.deposit_label') }}: {{ number_format((float) $service->deposit_amount) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.appointment_datetime') }}</label>
                            <input type="datetime-local" name="appointment_at"
                                   value="{{ old('appointment_at', now()->addDay()->setTime(14, 0)->format('Y-m-d\TH:i')) }}" required dir="ltr"
                                   class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none">
                        </div>

                        @if(! $isSalon)
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.your_address_mobile') }}</label>
                                <textarea name="customer_address" rows="2" required class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-600 focus:outline-none">{{ old('customer_address') }}</textarea>
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.notes_optional') }}</label>
                            <textarea name="customer_notes" rows="2" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm focus:border-amber-600 focus:outline-none">{{ old('customer_notes') }}</textarea>
                        </div>

                        <div class="rounded-2xl bg-sand/60 border border-amber-200 p-4 space-y-3">
                            <div class="text-xs font-bold text-amber-900">{{ __('app.submit_deposit_title') }}</div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-700 mb-1">{{ __('app.deposit_reference_label') }}</label>
                                <input type="text" name="deposit_reference" value="{{ old('deposit_reference') }}" dir="ltr"
                                       class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-600 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-700 mb-1">{{ __('app.deposit_receipt_note_label') }}</label>
                                <input type="text" name="deposit_receipt_note" value="{{ old('deposit_receipt_note') }}"
                                       class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-600 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-stone-700 mb-1">{{ __('app.deposit_receipt_file_label') }}</label>
                                <input type="file" name="deposit_receipt" accept=".jpg,.jpeg,.png,.webp,.pdf"
                                       class="w-full text-xs text-stone-600">
                            </div>
                        </div>

                        <button type="submit" class="w-full rounded-xl bg-espresso py-3 text-sm font-semibold text-white hover:bg-amber-900 transition shadow-sm">
                            {{ __('app.submit_booking') }}
                        </button>
                    </form>
                @endif
            @endguest
        </div>
    </div>
</div>
@endsection
