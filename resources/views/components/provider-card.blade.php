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

<article class="group flex flex-col justify-between rounded-[3px] border border-black/15 bg-white p-6 hover:border-black transition shadow-[0_2px_12px_rgba(0,0,0,0.03)]">
    <div>
        <div class="flex items-start justify-between gap-3 mb-4">
            <span class="inline-flex items-center rounded-[3px] border border-black/15 bg-[#F7F7F7] px-2.5 py-1 text-[11px] font-normal text-[#444444]">
                {{ $badgeText }}
            </span>
            <x-star-rating :rating="$rating" :count="$reviewsCount" />
        </div>

        <h3 class="text-xl font-light text-[#0D0D0D] group-hover:text-[#555555] transition">
            {{ $provider->displayName() }}
        </h3>

        <p class="mt-2 text-xs text-[#666666] flex items-center gap-2">
            <span>{{ $provider->displayCity() }}</span>
            <span>•</span>
            @if($isSalon)
                <span class="truncate">{{ $provider->displayAddress() }}</span>
            @else
                <span class="truncate">{{ __('app.coverage_radius', ['km' => $provider->max_radius_km]) }}</span>
            @endif
        </p>

        @if($summary = $provider->displayDescription())
            <p class="mt-4 text-sm font-light text-[#555555] line-clamp-2 leading-relaxed">
                {{ $summary }}
            </p>
        @endif

        @if(! $isSalon)
            <div class="mt-4 flex flex-wrap gap-2 text-xs">
                <span class="rounded-[3px] border border-black/10 bg-[#F7F7F7] px-2.5 py-1 text-[#333333]">
                    {{ __('app.travel_fee_label') }}: {{ number_format((float) $provider->travel_fee) }}
                </span>
                <span class="rounded-[3px] border border-black/15 px-2.5 py-1 {{ $provider->is_available ? 'text-[#0D0D0D] bg-[#EFEFEF]' : 'text-[#777777]' }}">
                    {{ $provider->is_available ? __('app.available_now') : __('app.unavailable_now') }}
                </span>
            </div>
        @else
            <div class="mt-4 text-xs text-[#666666]">
                {{ __('app.opening_hours') }}: <span class="text-[#0D0D0D]">{{ $provider->opening_hours }}</span>
            </div>
        @endif
    </div>

    <div class="mt-6 pt-4 border-t border-black/10 flex items-center justify-between gap-4">
        <span class="text-xs text-[#666666]">
            {{ __('app.services_count', ['count' => $servicesCount]) }}
        </span>
        <a href="{{ $routeUrl }}"
           class="inline-flex items-center justify-center rounded-[3px] bg-[#0D0D0D] px-5 py-2.5 text-xs font-normal text-white hover:bg-[#444444] transition">
            {{ __('app.view_details_book') }}
        </a>
    </div>
</article>
