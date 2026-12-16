@props(['provider', 'type', 'index' => 0, 'instant' => false])

@php
    $isSalon = $type === 'salon';
    $routeUrl = $isSalon ? route('salons.show', $provider->slug) : route('stylists.show', $provider->slug);
    $rating = $provider->averageRating();
    $minPrice = $provider->activeServices()->min('price');
    $firstPhoto = $provider->photos()->first();
    $palettes = [
        ['#4a2c3a', '#9a6a78'],
        ['#3a3350', '#8077a8'],
        ['#2f4a44', '#78a592'],
        ['#523a2c', '#b08a68'],
        ['#2d3f52', '#7896b8'],
        ['#52303a', '#b87884'],
    ];
    $p = $palettes[((int) $index) % count($palettes)];
    $bgStyle = $firstPhoto
        ? "background-image:url('" . route('photos.show', $firstPhoto) . "')"
        : "background:radial-gradient(circle at 20% 16%,rgba(255,232,205,.34),transparent 44%),radial-gradient(circle at 90% 95%,rgba(255,255,255,.1),transparent 40%),linear-gradient(150deg,{$p[0]},{$p[1]})";
    $isMen = $isSalon ? ($provider->category === 'mens_barbershop') : ($provider->specialty === 'mens_barber');
@endphp

<a href="{{ $routeUrl }}" {{ $attributes->merge(['class' => 'pc tap rv ' . ($instant ? 'in' : '')]) }}>
    <div class="pcm" style="transition-delay:{{ (((int) $index) % 3) * 0.12 }}s">
        <div class="ph pcb" style="{{ $bgStyle }}">
            @if(! $firstPhoto)
                <span class="deco">
                    @if($isMen)
                        <svg class="ic" width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="2.6"/><circle cx="6" cy="18" r="2.6"/><path d="M8 7.5L20 18M8 16.5L20 6"/></svg>
                    @else
                        <svg class="ic" width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 3l1.8 5.2L18 10l-5.2 1.8L11 17l-1.8-5.2L4 10l5.2-1.8z"/><path d="M19 15l.7 1.8 1.8.7-1.8.7L19 20l-.7-1.8-1.8-.7 1.8-.7z"/></svg>
                    @endif
                </span>
            @endif
        </div>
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
