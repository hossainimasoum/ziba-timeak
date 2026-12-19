@props(['provider', 'type', 'index' => 0, 'instant' => false])

@php
    $isSalon = $type === 'salon';
    $routeUrl = $isSalon ? route('salons.show', $provider->slug) : route('stylists.show', $provider->slug);
    $rating = $provider->averageRating();
    $minPrice = $provider->activeServices()->min('price');
    $firstPhoto = $provider->photos()->first();
    $salonPool = [
        asset('images/real/salon-1.jpg'),
        asset('images/real/salon-2.jpg'),
        asset('images/real/salon-3.jpg'),
        asset('images/real/salon-4.jpg'),
        asset('images/real/salon-5.jpg'),
    ];
    $stylistPool = [
        asset('images/real/stylist-1.jpg'),
        asset('images/real/stylist-2.jpg'),
        asset('images/real/stylist-3.jpg'),
        asset('images/real/stylist-4.jpg'),
    ];
    $slotIndex = ((int) $provider->id + (int) $index) % ($isSalon ? count($salonPool) : count($stylistPool));
    $fallbackImg = $isSalon ? $salonPool[$slotIndex] : $stylistPool[$slotIndex];
    $photoUrl = $firstPhoto ? route('photos.show', $firstPhoto) : $fallbackImg;
    $bgStyle = "background-image:url('{$photoUrl}')";
    $isMen = $isSalon ? in_array($provider->category, ['men', 'mens_barbershop'], true) : ($provider->specialty === 'mens_barber');
@endphp

<a href="{{ $routeUrl }}" {{ $attributes->merge(['class' => 'pc tap rv ' . ($instant ? 'in' : '')]) }}>
    <div class="pcm" style="transition-delay:{{ (((int) $index) % 3) * 0.12 }}s">
        <div class="ph pcb" style="{{ $bgStyle }}"></div>
        <div class="pcg"></div>
        @if($isSalon)
            <span class="tag" style="position:absolute;top:12px;inset-inline-start:12px;background:rgba(27,17,21,.72)">
                {{ __('app.categories.' . $provider->category) }}
            </span>
        @else
            <span class="tag" style="position:absolute;top:12px;inset-inline-start:12px;background:rgba(27,17,21,.72)">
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
