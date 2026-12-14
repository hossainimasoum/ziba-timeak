@props(['provider', 'type'])

@php
    $isSalon = $type === 'salon';
    $routeUrl = $isSalon ? route('salons.show', $provider->slug) : route('stylists.show', $provider->slug);
    $badgeText = $isSalon
        ? __('app.categories.' . $provider->category)
        : __('app.categories.' . $provider->specialty);
    $rating = $provider->averageRating();
    $reviewsCount = $provider->visibleReviews()->count();
    $servicesCount = $provider->activeServices()->count();
@endphp

<article class="group flex flex-col justify-between rounded-2xl border border-stone-200 bg-white p-5 shadow-sm hover:shadow-md hover:border-amber-300 transition">
    <div>
        <div class="flex items-start justify-between gap-3 mb-3">
            <span class="inline-flex items-center rounded-full bg-sand px-3 py-1 text-xs font-semibold text-amber-900">
                {{ $badgeText }}
            </span>
            <x-star-rating :rating="$rating" :count="$reviewsCount" />
        </div>

        <h3 class="text-lg font-bold text-espresso group-hover:text-amber-800 transition">
            {{ $provider->displayName() }}
        </h3>

        <p class="mt-1 text-xs text-stone-500 flex items-center gap-1.5">
            <span>{{ $provider->displayCity() }}</span>
            <span>•</span>
            @if($isSalon)
                <span class="truncate">{{ $provider->displayAddress() }}</span>
            @else
                <span class="truncate">{{ __('app.coverage_radius', ['km' => $provider->max_radius_km]) }}</span>
            @endif
        </p>

        @if($summary = $provider->displayDescription())
            <p class="mt-3 text-sm text-stone-600 line-clamp-2">
                {{ $summary }}
            </p>
        @endif

        @if(! $isSalon)
            <div class="mt-3 flex flex-wrap gap-2 text-xs">
                <span class="rounded-lg bg-stone-100 px-2.5 py-1 text-stone-700">
                    {{ __('app.travel_fee_label') }}: {{ number_format((float) $provider->travel_fee) }}
                </span>
                <span class="rounded-lg px-2.5 py-1 font-medium {{ $provider->is_available ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500' }}">
                    {{ $provider->is_available ? __('app.available_now') : __('app.unavailable_now') }}
                </span>
            </div>
        @else
            <div class="mt-3 text-xs text-stone-500">
                {{ __('app.opening_hours') }}: <span class="font-medium text-stone-700">{{ $provider->opening_hours }}</span>
            </div>
        @endif
    </div>

    <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between">
        <span class="text-xs font-medium text-stone-500">
            {{ __('app.services_count', ['count' => $servicesCount]) }}
        </span>
        <a href="{{ $routeUrl }}"
           class="inline-flex items-center rounded-xl bg-espresso px-4 py-2 text-xs font-semibold text-white hover:bg-amber-900 transition">
            {{ __('app.view_details_book') }}
        </a>
    </div>
</article>
