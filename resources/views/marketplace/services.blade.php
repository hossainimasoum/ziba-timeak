@extends('layouts.app')

@section('title', __('app.nav_services'))

@section('content')
@php $isRtl = app()->getLocale() === 'fa'; @endphp
<div class="wrap pgs">
    <div class="pgh">
        <h1 class="h1">{{ __('app.nav_services') }}</h1>
        <p class="lead">{{ $isRtl ? 'یک خدمت را انتخاب کن تا آرایشگاه‌هایی که ارائه می‌دهند را ببینی.' : __('app.services_and_prices') }}</p>
    </div>

    <div class="chips" style="margin-bottom:26px">
        @foreach([['all', $isRtl ? 'همه' : 'All'], ['men', $isRtl ? 'آقایان' : 'Men'], ['women', $isRtl ? 'بانوان' : 'Women']] as $chip)
            <a href="{{ route('services.index', ['sf' => $chip[0]]) }}" class="chp tap {{ $sf === $chip[0] ? 'on' : '' }}">
                {{ $chip[1] }}
            </a>
        @endforeach
    </div>

    <div class="srows">
        @forelse($services as $svc)
            @php
                $owner = $svc->serviceable;
                $url = $owner instanceof \App\Models\Salon
                    ? route('salons.show', $owner->slug)
                    : ($owner instanceof \App\Models\MobileStylist ? route('stylists.show', $owner->slug) : route('salons.index'));
            @endphp
            <a href="{{ $url }}" class="srow">
                <span class="sn">{{ $svc->displayName() }}</span>
                <span class="sd">{{ $owner?->displayName() }} • {{ __('app.duration_mins', ['mins' => $svc->duration_minutes]) }}</span>
                <span class="sp">{{ number_format((float) $svc->price) }} {{ __('app.currency') }}</span>
            </a>
        @empty
            <div class="empty">{{ __('app.no_providers_found') }}</div>
        @endforelse
    </div>
</div>
@endsection
