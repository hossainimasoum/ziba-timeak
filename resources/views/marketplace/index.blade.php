@extends('layouts.app')

@section('title', __('app.nav_explore'))

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
    <!-- Hero Search Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-espresso px-6 py-10 sm:px-12 sm:py-14 text-white shadow-xl">
        <div class="max-w-3xl">
            <span class="inline-flex items-center rounded-full bg-amber-500/20 border border-amber-400/30 px-3.5 py-1 text-xs font-semibold text-amber-200">
                {{ __('app.hero_badge') }}
            </span>
            <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight">
                {{ __('app.hero_title') }}
            </h1>
            <p class="mt-4 text-sm sm:text-base text-stone-300 leading-relaxed">
                {{ __('app.hero_subtitle') }}
            </p>
        </div>

        <form method="GET" action="{{ route('home') }}" class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 bg-white/10 backdrop-blur rounded-2xl p-3 border border-white/15">
            <input type="text" name="q" value="{{ $q }}" placeholder="{{ __('app.search_placeholder') }}"
                   class="lg:col-span-2 rounded-xl bg-white px-4 py-2.5 text-sm text-espresso placeholder:text-stone-400 focus:outline-none">

            <select name="type" class="rounded-xl bg-white px-3.5 py-2.5 text-sm text-espresso focus:outline-none">
                <option value="all" @selected($type === 'all')>{{ __('app.all_provider_types') }}</option>
                <option value="salon" @selected($type === 'salon')>{{ __('app.type_salons_only') }}</option>
                <option value="mobile_stylist" @selected($type === 'mobile_stylist')>{{ __('app.type_mobile_only') }}</option>
            </select>

            <select name="category" class="rounded-xl bg-white px-3.5 py-2.5 text-sm text-espresso focus:outline-none">
                <option value="">{{ __('app.all_categories') }}</option>
                <option value="mens_barbershop" @selected($category === 'mens_barbershop')>{{ __('app.categories.mens_barbershop') }}</option>
                <option value="womens_salon" @selected($category === 'womens_salon')>{{ __('app.categories.womens_salon') }}</option>
                <option value="unisex" @selected($category === 'unisex')>{{ __('app.categories.unisex') }}</option>
                <option value="mens_barber" @selected($category === 'mens_barber')>{{ __('app.categories.mens_barber') }}</option>
                <option value="womens_stylist" @selected($category === 'womens_stylist')>{{ __('app.categories.womens_stylist') }}</option>
            </select>

            <div class="sm:col-span-2 flex gap-2">
                <select name="city" class="flex-1 min-w-0 rounded-xl bg-white px-3.5 py-2.5 text-sm text-espresso focus:outline-none">
                    <option value="">{{ __('app.all_cities') }}</option>
                    @foreach($cities as $cityOption)
                        <option value="{{ $cityOption }}" @selected($city === $cityOption)>{{ $cityOption }}</option>
                    @endforeach
                </select>
                <button type="submit" class="shrink-0 rounded-xl bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-500 transition">
                    {{ __('app.search_button') }}
                </button>
            </div>
        </form>
    </div>

    @if($salons->isEmpty() && $stylists->isEmpty())
        <div class="mt-10 rounded-2xl border border-stone-200 bg-white p-10 text-center text-stone-600">
            {{ __('app.no_providers_found') }}
        </div>
    @endif

    @if($salons->isNotEmpty())
        <div class="mt-10">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-2xl font-bold text-espresso">{{ __('app.featured_salons') }}</h2>
                <span class="text-xs font-semibold text-stone-500">{{ $salons->count() }}</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($salons as $salon)
                    <x-provider-card :provider="$salon" type="salon" />
                @endforeach
            </div>
        </div>
    @endif

    @if($stylists->isNotEmpty())
        <div class="mt-12">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-2xl font-bold text-espresso">{{ __('app.featured_stylists') }}</h2>
                <span class="text-xs font-semibold text-stone-500">{{ $stylists->count() }}</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($stylists as $stylist)
                    <x-provider-card :provider="$stylist" type="mobile_stylist" />
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
