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
    $minPrice = $provider->activeServices()->min('price');
    $firstPhoto = $provider->photos()->first();
    $coverUrl = $firstPhoto
        ? route('photos.show', $firstPhoto)
        : ($isSalon
            ? ($provider->category === 'mens_barbershop' ? asset('images/salon-barber.jpg') : asset('images/salon-beauty.jpg'))
            : asset('images/stylist-mobile.jpg'));
@endphp

<article class="group flex flex-col justify-between v-card v-card-hover overflow-hidden transition">
    <div>
        <!-- Editorial Cover Visual -->
        <a href="{{ $routeUrl }}" class="block relative h-44 overflow-hidden border-b v-border">
            <img src="{{ $coverUrl }}" alt="{{ $provider->displayName() }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
            <span class="absolute top-3 start-3 inline-flex items-center rounded-full border v-border-strong px-3 py-1 text-[11px] font-medium v-text"
                  style="background: var(--v-glass); backdrop-filter: blur(10px);">
                {{ $badgeText }}
            </span>
        </a>

        <div class="p-5 pb-3">
            <div class="flex items-center justify-between gap-2 mb-1.5">
                <h3 class="text-lg font-medium v-text group-hover:v-acc-text transition truncate">
                    <a href="{{ $routeUrl }}">{{ $provider->displayName() }}</a>
                </h3>
                <x-star-rating :rating="$rating" :count="$reviewsCount" />
            </div>

            <p class="text-xs v-muted flex items-center gap-2">
                <span>{{ $provider->displayCity() }}</span>
                <span>•</span>
                @if($isSalon)
                    <span class="truncate">{{ $provider->displayAddress() }}</span>
                @else
                    <span class="truncate">{{ __('app.coverage_radius', ['km' => $provider->max_radius_km]) }}</span>
                @endif
            </p>

            @if($summary = $provider->displayDescription())
                <p class="mt-3 text-xs sm:text-sm font-light v-text-secondary line-clamp-2 leading-relaxed">
                    {{ $summary }}
                </p>
            @endif

            @if(! $isSalon)
                <div class="mt-3.5 flex flex-wrap gap-2 text-[11px]">
                    <span class="rounded-full border v-border v-surface-band px-3 py-1 v-text-secondary">
                        {{ __('app.travel_fee_label') }}: {{ number_format((float) $provider->travel_fee) }} {{ __('app.currency') }}
                    </span>
                    <span class="rounded-full px-3 py-1 {{ $provider->is_available ? 'v-pill-soft' : 'v-muted border v-border' }}">
                        {{ $provider->is_available ? __('app.available_now') : __('app.unavailable_now') }}
                    </span>
                </div>
            @else
                <div class="mt-3.5 text-xs v-muted">
                    {{ __('app.opening_hours') }}: <span class="v-text">{{ $provider->opening_hours }}</span>
                </div>
            @endif
        </div>
    </div>

    <div class="px-5 pb-5 pt-3 border-t v-border flex items-center justify-between gap-3">
        <div class="text-xs">
            @if($minPrice)
                <span class="v-muted">{{ __('app.starting_from') }}</span>
                <strong class="block v-acc-text font-semibold">{{ number_format((float) $minPrice) }} {{ __('app.currency') }}</strong>
            @else
                <span class="v-muted">{{ __('app.services_count', ['count' => $servicesCount]) }}</span>
            @endif
        </div>
        <a href="{{ $routeUrl }}"
           class="inline-flex items-center justify-center v-btn-primary px-5 py-2.5 text-xs">
            {{ __('app.view_details_book') }}
        </a>
    </div>
</article>
