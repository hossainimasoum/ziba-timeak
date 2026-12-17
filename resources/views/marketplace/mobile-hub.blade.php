@extends('layouts.app')

@section('title', __('app.nav_stylists'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'fa';
    $palettes = [
        ['#4a2c3a', '#9a6a78'],
        ['#3a3350', '#8077a8'],
        ['#2f4a44', '#78a592'],
        ['#523a2c', '#b08a68'],
        ['#2d3f52', '#7896b8'],
        ['#52303a', '#b87884'],
    ];
@endphp
<!-- Exact Barbers / Mobile Stylists Page (.bgrid + .bcd) from index.html -->
<div class="wrap pgs">
    <div class="pgh">
        <h1 class="h1">{{ __('app.nav_stylists') }}</h1>
        <p class="lead">{{ $isRtl ? 'آرایشگران سیار به محل تو می‌آیند. برای درخواست، وارد حساب مشتری شو.' : __('app.stylist_comes_desc') }}</p>
    </div>

    <div class="bgrid">
        @forelse($stylists as $idx => $stylist)
            @php
                $firstPhoto = $stylist->photos()->first();
                $stylistPool = [
                    asset('images/real/stylist-1.jpg'),
                    asset('images/real/stylist-2.jpg'),
                    asset('images/real/stylist-3.jpg'),
                    asset('images/real/stylist-4.jpg'),
                ];
                $portraitUrl = $firstPhoto
                    ? route('photos.show', $firstPhoto)
                    : $stylistPool[((int) $stylist->id + $idx) % count($stylistPool)];
            @endphp
            <div>
                <a href="{{ route('stylists.show', $stylist->slug) }}" class="bcd tap">
                    <div class="bcm" style="background-image:url('{{ $portraitUrl }}');">
                        <span class="tag">{{ __('app.nav_mobile_short') }}</span>
                    </div>
                    <div class="b">{{ $stylist->displayName() }}</div>
                    <div class="mute sm">{{ __('app.categories.' . $stylist->specialty) }}</div>
                    <div class="faint sm">{{ $stylist->displayCity() }} • {{ number_format((float) $stylist->travel_fee) }} {{ __('app.currency') }}</div>
                </a>
                <a href="{{ route('stylists.show', $stylist->slug) }}" class="btn alt s" style="margin-top:10px">
                    {{ __('app.send_request_btn') }}
                </a>
            </div>
        @empty
            <div style="grid-column:1/-1" class="empty">{{ __('app.no_providers_found') }}</div>
        @endforelse
    </div>

    @auth
        @if(auth()->user()->role === 'customer')
            <div class="sec" style="margin-top:52px">
                <h2>{{ __('app.my_mobile_requests_title') }}</h2>
            </div>
            @forelse($myMobileRequests as $reqBooking)
                <div class="row" style="align-items:flex-start;flex-wrap:wrap">
                    <div class="grow">
                        <div class="b">{{ $reqBooking->service?->displayName() }}، {{ $reqBooking->bookable?->displayName() }}</div>
                        <div class="mute sm" dir="ltr">{{ $reqBooking->appointment_at->format('Y-m-d H:i') }}</div>
                        @if($reqBooking->customer_address)
                            <div class="mute sm">{{ $reqBooking->customer_address }}</div>
                        @endif
                        <div style="margin-top:8px"><x-status-badge :status="$reqBooking->status" /></div>
                    </div>
                    <div style="display:flex;gap:8px;align-items:center">
                        <a href="{{ route('bookings.chat.show', $reqBooking) }}" class="btn s">{{ __('app.chat_call_btn') }}</a>
                        <a href="{{ route('customer.bookings.index') }}" class="btn alt s">{{ __('app.nav_my_bookings') }}</a>
                    </div>
                </div>
            @empty
                <div class="empty">{{ __('app.no_mobile_requests_yet') }}</div>
            @endforelse
        @endif
    @endauth
</div>
@endsection
