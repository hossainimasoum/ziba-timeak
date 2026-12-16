@props(['provider', 'type', 'index' => 0, 'instant' => false])

@php
    $isSalon = $type === 'salon';
    $routeUrl = $isSalon ? route('salons.show', $provider->slug) : route('stylists.show', $provider->slug);
    $rating = $provider->averageRating();
    $minPrice = $provider->activeServices()->min('price');
    $firstPhoto = $provider->photos()->first();
    $fallbackImg = $isSalon
        ? match ($provider->category) {
            'mens_barbershop' => asset('images/salon-barber.jpg'),
            'womens_salon' => asset('images/salon-beauty.jpg'),
            default => asset('images/salon-unisex.jpg'),
        }
        : match ($provider->specialty) {
            'mens_barber' => asset('images/barber-portrait.jpg'),
            'womens_stylist' => asset('images/stylist-portrait.jpg'),
            default => asset('images/stylist-mobile.jpg'),
        };
    $photoUrl = $firstPhoto ? route('photos.show', $firstPhoto) : $fallbackImg;
    $bgStyle = "background-image:url('{$photoUrl}')";
    $isMen = $isSalon ? ($provider->category === 'mens_barbershop') : ($provider->specialty === 'mens_barber');
@endphp

<a href="{{ $routeUrl }}" {{ $attributes->merge(['class' => 'pc tap rv ' . ($instant ? 'in' : '')]) }}>
    <div class="pcm" style="transition-delay:{{ (((int) $index) % 3) * 0.12 }}s">
        <div class="ph pcb" style="{{ $bgStyle }}"></div>
        <div class="pcg"></div>
        @if(! $isSalon)
            <span class="tag">
                <svg class="ic" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 17v-4l2-5.5h12L20 13v4"/><path d="M3.5 17h17"/><circle cx="8" cy="17" r="1.7"/><circle cx="16" cy="17" r="1.7"/><path d="M4 13h16"/></svg>
                {{ __('app.nav_mobile_short') }}
            </span>
        @endif
        <div class="pct">
            <div class="pn">{{ $provider->displayName() }}</div>
            <div class="pl">{{ $provider->displayCity() }}@if($isSalon && $provider->displayAddress())، {{ \Illuminate\Support\Str::limit($provider->displayAddress(), 32) }}@endif</div>
            <div class="meta">
                <x-star-rating :rating="$rating" />
            </div>
            @if($minPrice)
                <div class="pf">{{ app()->getLocale() === 'fa' ? 'از ' : __('app.starting_from') . ' ' }}{{ number_format((float) $minPrice) }} {{ __('app.currency') }}</div>
            @endif
        </div>
    </div>
</a>
