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

<article class="group flex flex-col justify-between v-card v-card-hover p-6 transition">
    <div>
        <div class="flex items-start justify-between gap-3 mb-4">
            <span class="inline-flex items-center rounded-[3px] border v-border v-surface-band px-2.5 py-1 text-[11px] font-normal v-text-secondary">
                {{ $badgeText }}
            </span>
            <x-star-rating :rating="$rating" :count="$reviewsCount" />
        </div>

        <h3 class="text-xl font-light v-text group-hover:opacity-75 transition">
            {{ $provider->displayName() }}
        </h3>

        <p class="mt-2 text-xs v-muted flex items-center gap-2">
            <span>{{ $provider->displayCity() }}</span>
            <span>•</span>
            @if($isSalon)
                <span class="truncate">{{ $provider->displayAddress() }}</span>
            @else
                <span class="truncate">{{ __('app.coverage_radius', ['km' => $provider->max_radius_km]) }}</span>
            @endif
        </p>

        @if($summary = $provider->displayDescription())
            <p class="mt-4 text-sm font-light v-text-secondary line-clamp-2 leading-relaxed">
                {{ $summary }}
            </p>
        @endif

        @if(! $isSalon)
            <div class="mt-4 flex flex-wrap gap-2 text-xs">
                <span class="rounded-[3px] border v-border v-surface-band px-2.5 py-1 v-text-secondary">
                    {{ __('app.travel_fee_label') }}: {{ number_format((float) $provider->travel_fee) }} {{ __('app.currency') }}
                </span>
                <span class="rounded-[3px] border v-border px-2.5 py-1 {{ $provider->is_available ? 'v-pill-soft' : 'v-muted' }}">
                    {{ $provider->is_available ? __('app.available_now') : __('app.unavailable_now') }}
                </span>
            </div>
        @else
            <div class="mt-4 text-xs v-muted">
                {{ __('app.opening_hours') }}: <span class="v-text">{{ $provider->opening_hours }}</span>
            </div>
        @endif
    </div>

    <div class="mt-6 pt-4 border-t v-border flex items-center justify-between gap-4">
        <span class="text-xs v-muted">
            {{ __('app.services_count', ['count' => $servicesCount]) }}
        </span>
        <a href="{{ $routeUrl }}"
           class="inline-flex items-center justify-center v-btn-primary px-5 py-2.5 text-xs font-normal">
            {{ __('app.view_details_book') }}
        </a>
    </div>
</article>
