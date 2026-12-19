@extends('layouts.app')

@section('title', __('app.nav_salons'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'fa';
    $cats = [
        ['all', $isRtl ? 'همه' : 'All'],
        ['women', __('app.categories.women')],
        ['men', __('app.categories.men')],
        ['unisex', __('app.categories.unisex')],
    ];
@endphp
<div class="wrap pgs">
    <div class="pgh">
        <h1 class="h1">{{ __('app.nav_salons') }}</h1>
        <p class="lead">{{ $isRtl ? 'قیمت و خدمات هر آرایشگاه را ببین و بر اساس دسته‌بندی مقایسه کن.' : __('app.directory_subtitle') }}</p>
    </div>

    <form method="GET" action="{{ route('salons.index') }}" class="srch">
        <input type="hidden" name="cat" value="{{ $cat }}">
        <svg class="ic" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
        <input type="text" name="q" value="{{ $q }}" placeholder="{{ $isRtl ? 'جستجوی نام، منطقه یا خدمت' : __('app.search_placeholder') }}">
        <button type="submit" class="btn s">{{ __('app.search_button') }}</button>
    </form>

    <div class="chips" style="margin-bottom:22px">
        @foreach($cats as $c)
            <a href="{{ route('salons.index', array_filter(['cat' => $c[0] === 'all' ? null : $c[0], 'q' => $q !== '' ? $q : null])) }}"
               class="chp tap {{ $cat === $c[0] ? 'on' : '' }}">
                {{ $c[1] }}
            </a>
        @endforeach
    </div>

    <div class="pgrid" id="salonList">
        @forelse($salons as $idx => $salon)
            <x-provider-card :provider="$salon" type="salon" :index="$idx" :instant="true" />
        @empty
            <div style="grid-column:1/-1" class="empty">{{ __('app.no_providers_found') }}</div>
        @endforelse
    </div>
</div>
@endsection
