@extends('layouts.app')

@section('title', __('app.nav_my_bookings'))

@section('content')
@php
    $activeBookings = $bookings->filter(fn ($b) => in_array($b->status, ['confirmed', 'awaiting_confirmation'], true) && $b->appointment_at->isFuture())->values();
    $waitlistBookings = $bookings->filter(fn ($b) => $b->status === 'pending_deposit')->values();
    $pastBookings = $bookings->filter(fn ($b) => in_array($b->status, ['completed', 'cancelled', 'rejected'], true) || (in_array($b->status, ['confirmed', 'awaiting_confirmation'], true) && ! $b->appointment_at->isFuture()))->values();
    $defaultTab = request()->query('tab', $activeBookings->isNotEmpty() ? 'up' : ($waitlistBookings->isNotEmpty() ? 'wl' : 'up'));
@endphp

<div class="pwrap" style="padding-top:24px">
    <div class="hdr">
        <div>
            <h1>{{ __('app.nav_my_bookings') }}</h1>
        </div>
        <div class="acts">
            <a href="{{ route('salons.index') }}" class="btn ghost s">{{ __('app.all_salons_link') }}</a>
        </div>
    </div>

    <!-- Exact .seg 3-Tab Control from index.html -->
    <div class="seg">
        <button type="button" data-bt="up" onclick="switchBookingTab('up')" class="tap {{ $defaultTab === 'up' ? 'on' : '' }}">
            {{ __('app.tab_active_bookings') }}{{ $activeBookings->count() > 0 ? ' (' . $activeBookings->count() . ')' : '' }}
        </button>
        <button type="button" data-bt="wl" onclick="switchBookingTab('wl')" class="tap {{ $defaultTab === 'wl' ? 'on' : '' }}">
            {{ __('app.tab_waitlist_bookings') }}{{ $waitlistBookings->count() > 0 ? ' (' . $waitlistBookings->count() . ')' : '' }}
        </button>
        <button type="button" data-bt="past" onclick="switchBookingTab('past')" class="tap {{ $defaultTab === 'past' ? 'on' : '' }}">
            {{ __('app.tab_past_bookings') }}{{ $pastBookings->count() > 0 ? ' (' . $pastBookings->count() . ')' : '' }}
        </button>
    </div>

    <div id="demo-cancel-toast" class="hidden row" style="border-color:var(--acc)">
        <span class="sm" style="color:var(--acc)">{{ __('app.simulate_cancel_toast') }}</span>
    </div>

    <div id="booking-pane-up" class="{{ $defaultTab === 'up' ? '' : 'hidden' }}">
        @forelse($activeBookings as $booking)
            @include('customer.partials.booking-card', ['booking' => $booking])
        @empty
            <div class="empty">
                <svg class="ic" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="16" rx="3.5"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                <div>{{ __('app.empty_active_bookings') }}</div>
                <div style="margin-top:14px"><a href="{{ route('salons.index') }}" class="btn s">{{ __('app.all_salons_link') }}</a></div>
            </div>
        @endforelse
    </div>

    <div id="booking-pane-wl" class="{{ $defaultTab === 'wl' ? '' : 'hidden' }}">
        @forelse($waitlistBookings as $booking)
            @include('customer.partials.booking-card', ['booking' => $booking])
        @empty
            <div class="empty">
                <svg class="ic" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                <div>{{ __('app.empty_waitlist_bookings') }}</div>
            </div>
        @endforelse
    </div>

    <div id="booking-pane-past" class="{{ $defaultTab === 'past' ? '' : 'hidden' }}">
        @forelse($pastBookings as $booking)
            @include('customer.partials.booking-card', ['booking' => $booking])
        @empty
            <div class="empty">
                <svg class="ic" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="16" rx="3.5"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                <div>{{ __('app.empty_past_bookings') }}</div>
            </div>
        @endforelse
    </div>

    <div class="demo">
        <div class="b sm">{{ __('app.demo_tools_title') }}</div>
        <div class="mute sm" style="margin-bottom:10px">{{ __('app.demo_tools_desc') }}</div>
        <button type="button" onclick="triggerDemoCancelNotice()" class="btn alt s tap">{{ __('app.simulate_cancel_btn') }}</button>
    </div>
</div>

<script>
function switchBookingTab(tab) {
    ['up', 'wl', 'past'].forEach(function (k) {
        var pane = document.getElementById('booking-pane-' + k);
        var btn = document.querySelector('[data-bt="' + k + '"]');
        if (pane) pane.classList.toggle('hidden', k !== tab);
        if (btn) btn.classList.toggle('on', k === tab);
    });
}
function triggerDemoCancelNotice() {
    var el = document.getElementById('demo-cancel-toast');
    if (!el) return;
    el.classList.remove('hidden');
    setTimeout(function () { el.classList.add('hidden'); }, 4500);
}
</script>
@endsection
