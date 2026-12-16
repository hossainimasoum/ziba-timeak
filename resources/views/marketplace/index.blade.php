@extends('layouts.app')

@section('title', __('app.nav_explore'))

@section('content')
@php
    $isFiltered = $q !== '' || $city !== '' || $category !== '' || $type !== 'all' || $minRating > 0 || $maxPrice !== null || $sort !== 'latest';
    $showcaseItems = collect();
    foreach ($salons->take(3) as $item) {
        $showcaseItems->push(['provider' => $item, 'type' => 'salon']);
    }
    foreach ($stylists->take(3) as $item) {
        $showcaseItems->push(['provider' => $item, 'type' => 'mobile_stylist']);
    }
@endphp

<!-- 1. Clean Architectural Split Hero (No Dark Gradients — Adapts to Light & Dark Theme) -->
<section class="v-bg border-b v-border">
    <div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-12 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            <p class="text-[11px] uppercase tracking-[0.25em] v-muted">
                {{ __('app.hero_badge') }}
            </p>
            <h1 class="text-[30px] sm:text-[38px] font-light leading-tight v-text">
                {{ __('app.hero_title') }}
            </h1>
            <p class="text-[17px] sm:text-[20px] font-light leading-relaxed v-muted max-w-xl">
                {{ __('app.hero_subtitle') }}
            </p>

            <!-- Search & Filter Bar -->
            <form method="GET" action="{{ route('home') }}"
                  class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-2.5 v-surface-band border v-border rounded-[3px] p-3">
                <input type="text" name="q" value="{{ $q }}" placeholder="{{ __('app.search_placeholder') }}"
                       class="sm:col-span-2 vand-input px-4 py-2.5 text-sm">

                <select name="type" class="vand-input px-3.5 py-2.5 text-sm">
                    <option value="all" @selected($type === 'all')>{{ __('app.all_provider_types') }}</option>
                    <option value="salon" @selected($type === 'salon')>{{ __('app.type_salons_only') }}</option>
                    <option value="mobile_stylist" @selected($type === 'mobile_stylist')>{{ __('app.type_mobile_only') }}</option>
                </select>

                <select name="category" class="vand-input px-3.5 py-2.5 text-sm">
                    <option value="">{{ __('app.all_categories') }}</option>
                    <option value="mens_barbershop" @selected($category === 'mens_barbershop')>{{ __('app.categories.mens_barbershop') }}</option>
                    <option value="womens_salon" @selected($category === 'womens_salon')>{{ __('app.categories.womens_salon') }}</option>
                    <option value="unisex" @selected($category === 'unisex')>{{ __('app.categories.unisex') }}</option>
                    <option value="mens_barber" @selected($category === 'mens_barber')>{{ __('app.categories.mens_barber') }}</option>
                    <option value="womens_stylist" @selected($category === 'womens_stylist')>{{ __('app.categories.womens_stylist') }}</option>
                </select>

                <select name="city" class="vand-input px-3.5 py-2.5 text-sm">
                    <option value="">{{ __('app.all_cities') }}</option>
                    @foreach($cities as $cityOption)
                        <option value="{{ $cityOption }}" @selected($city === $cityOption)>{{ $cityOption }}</option>
                    @endforeach
                </select>

                <select name="min_rating" class="vand-input px-3.5 py-2.5 text-sm">
                    <option value="0" @selected((float) $minRating === 0.0)>{{ __('app.any_rating') }}</option>
                    <option value="4" @selected((float) $minRating === 4.0)>4.0+ ★</option>
                    <option value="3" @selected((float) $minRating === 3.0)>3.0+ ★</option>
                </select>

                <input type="number" name="max_price" value="{{ $maxPrice }}" min="0" step="1000"
                       placeholder="{{ __('app.max_price_placeholder') }} ({{ __('app.currency') }})"
                       class="vand-input px-3.5 py-2.5 text-sm">

                <select name="sort" class="vand-input px-3.5 py-2.5 text-sm">
                    <option value="latest" @selected($sort === 'latest')>{{ __('app.sort_latest') }}</option>
                    <option value="rating_desc" @selected($sort === 'rating_desc')>{{ __('app.sort_rating_desc') }}</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>{{ __('app.sort_price_asc') }}</option>
                </select>

                <button type="submit" class="sm:col-span-2 v-btn-primary px-6 py-2.5 text-sm font-normal">
                    {{ __('app.search_button') }}
                </button>
            </form>
        </div>

        <!-- Clean Framed Editorial Visual (No Black Gradient Overlay) -->
        <div class="lg:col-span-5">
            <div class="border v-border rounded-[3px] v-surface-band p-3">
                <div class="aspect-[4/3] overflow-hidden rounded-[2px]">
                    <img src="{{ asset('images/salon-beauty.jpg') }}"
                         alt="{{ __('app.brand_name') }}"
                         class="w-full h-full object-cover grayscale contrast-105">
                </div>
                <div class="pt-3 px-1 flex items-center justify-between text-[11px] v-muted">
                    <span class="vand-editorial-serif italic v-text">{{ __('app.brand_name') }} Editorial</span>
                    <span>{{ __('app.featured_salons') }} &amp; {{ __('app.featured_stylists') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3-Discipline Architectural Index Strip -->
<section class="v-surface-alt border-b v-border">
    <div class="max-w-[1170px] mx-auto px-5 sm:px-8 grid grid-cols-1 sm:grid-cols-3">
        <a href="{{ route('home', ['type' => 'salon', 'category' => 'mens_barbershop']) }}"
           class="group py-6 sm:px-6 ps-0 border-b sm:border-b-0 sm:border-e v-border flex items-center justify-between hover:opacity-75 transition">
            <div>
                <span class="text-[11px] font-mono v-subtle" dir="ltr">01</span>
                <div class="mt-1 text-base font-normal v-text group-hover:underline">{{ __('app.discipline_mens') }}</div>
            </div>
            <span class="text-sm v-muted transition">→</span>
        </a>
        <a href="{{ route('home', ['type' => 'salon', 'category' => 'womens_salon']) }}"
           class="group py-6 sm:px-6 border-b sm:border-b-0 sm:border-e v-border flex items-center justify-between hover:opacity-75 transition">
            <div>
                <span class="text-[11px] font-mono v-subtle" dir="ltr">02</span>
                <div class="mt-1 text-base font-normal v-text group-hover:underline">{{ __('app.discipline_womens') }}</div>
            </div>
            <span class="text-sm v-muted transition">→</span>
        </a>
        <a href="{{ route('home', ['type' => 'mobile_stylist']) }}"
           class="group py-6 sm:px-6 pe-0 flex items-center justify-between hover:opacity-75 transition">
            <div>
                <span class="text-[11px] font-mono v-subtle" dir="ltr">03</span>
                <div class="mt-1 text-base font-normal v-text group-hover:underline">{{ __('app.discipline_mobile') }}</div>
            </div>
            <span class="text-sm v-muted transition">→</span>
        </a>
    </div>
</section>

<!-- 2. Alternating Split Showcase Bands (Zero Gradients) -->
@if(! $isFiltered && $showcaseItems->isNotEmpty())
    @foreach($showcaseItems as $idx => $entry)
        @php
            $provider = $entry['provider'];
            $isSalon = $entry['type'] === 'salon';
            $bgImage = $isSalon
                ? ($provider->category === 'mens_barbershop' ? asset('images/salon-barber.jpg') : asset('images/salon-beauty.jpg'))
                : asset('images/stylist-mobile.jpg');
            $routeUrl = $isSalon ? route('salons.show', $provider->slug) : route('stylists.show', $provider->slug);
            $catKey = $isSalon ? $provider->category : $provider->specialty;
            $isOdd = $idx % 2 === 1;
            $minPrice = $provider->activeServices()->min('price');
        @endphp
        <section class="{{ $isOdd ? 'v-surface-band' : 'v-bg' }} border-b v-border py-16 sm:py-24">
            <div class="max-w-[1170px] mx-auto px-5 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6 {{ $isOdd ? 'lg:order-2' : 'lg:order-1' }}">
                    <div class="v-card p-3">
                        <div class="aspect-[16/10] overflow-hidden rounded-[2px]">
                            <img src="{{ $bgImage }}"
                                 alt="{{ $provider->displayName() }}"
                                 class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 {{ $isOdd ? 'lg:order-1' : 'lg:order-2' }}">
                    <div class="max-w-[460px]">
                        <div class="flex items-center gap-3 text-[11px] uppercase tracking-[0.2em] v-muted mb-3">
                            <span class="font-mono v-text" dir="ltr">0{{ $idx + 1 }}</span>
                            <span>•</span>
                            <span>{{ __('app.categories.' . $catKey) }}</span>
                            <span>•</span>
                            <span>{{ $provider->displayCity() }}</span>
                        </div>

                        <h2 class="text-[28px] sm:text-[34px] font-light leading-tight v-text">
                            {{ $provider->displayName() }}
                        </h2>

                        <p class="mt-3.5 text-[18px] sm:text-[21px] font-light leading-snug v-muted">
                            {{ $provider->displayDescription() ?? ($isSalon ? $provider->displayAddress() : $provider->displayCoverageAreas()) }}
                        </p>

                        <div class="mt-6 pt-4 border-t v-border flex flex-wrap items-center gap-6 text-xs v-muted">
                            <x-star-rating :rating="$provider->averageRating()" :count="$provider->visibleReviews()->count()" />
                            @if($minPrice)
                                <span>{{ __('app.starting_from') }}: <strong class="v-text font-medium">{{ number_format((float) $minPrice) }} {{ __('app.currency') }}</strong></span>
                            @endif
                        </div>

                        <div class="mt-7">
                            <a href="{{ $routeUrl }}"
                               class="inline-flex items-center justify-center w-full sm:w-[360px] h-[45px] v-btn-primary text-[15px] font-light">
                                {{ __('app.view_details_book') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach
@endif

<!-- 3-Step Reservation Guide -->
<section class="v-bg border-b v-border py-14 sm:py-20">
    <div class="max-w-[1170px] mx-auto px-5 sm:px-8">
        <h2 class="text-[26px] sm:text-[30px] font-light v-text mb-10">{{ __('app.how_it_works_title') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([1, 2, 3] as $stepNum)
                <div class="rounded-[3px] border v-border v-surface-alt p-6 space-y-2.5">
                    <span class="inline-block text-xs font-mono v-subtle" dir="ltr">0{{ $stepNum }}</span>
                    <h3 class="text-lg font-normal v-text">{{ __("app.step_{$stepNum}_title") }}</h3>
                    <p class="text-sm font-light v-muted leading-relaxed">{{ __("app.step_{$stepNum}_desc") }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Directory Section -->
<section class="v-surface-band border-b v-border py-16 sm:py-24">
    <div class="max-w-[1170px] mx-auto px-5 sm:px-8">
        <div class="max-w-[540px] mb-12">
            <h2 class="text-[28px] sm:text-[34px] font-light v-text">{{ __('app.directory_title') }}</h2>
            <p class="mt-2 text-[17px] sm:text-[19px] font-light v-muted">{{ __('app.directory_subtitle') }}</p>
        </div>

        @if($salons->isEmpty() && $stylists->isEmpty())
            <div class="v-card p-12 text-center v-muted">
                {{ __('app.no_providers_found') }}
            </div>
        @endif

        @if($salons->isNotEmpty())
            <div class="mb-14">
                <div class="flex items-center justify-between border-b v-border pb-3 mb-6">
                    <h3 class="text-xl font-light v-text">{{ __('app.featured_salons') }}</h3>
                    <span class="text-xs v-muted">{{ $salons->count() }}</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($salons as $salon)
                        <x-provider-card :provider="$salon" type="salon" />
                    @endforeach
                </div>
            </div>
        @endif

        @if($stylists->isNotEmpty())
            <div>
                <div class="flex items-center justify-between border-b v-border pb-3 mb-6">
                    <h3 class="text-xl font-light v-text">{{ __('app.featured_stylists') }}</h3>
                    <span class="text-xs v-muted">{{ $stylists->count() }}</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($stylists as $stylist)
                        <x-provider-card :provider="$stylist" type="mobile_stylist" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
