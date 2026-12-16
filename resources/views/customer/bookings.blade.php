@extends('layouts.app')

@section('title', __('app.nav_my_bookings'))

@section('content')
@php
    $activeBookings = $bookings->filter(fn ($b) => in_array($b->status, ['confirmed', 'awaiting_confirmation'], true) && $b->appointment_at->isFuture())->values();
    $waitlistBookings = $bookings->filter(fn ($b) => $b->status === 'pending_deposit')->values();
    $pastBookings = $bookings->filter(fn ($b) => in_array($b->status, ['completed', 'cancelled', 'rejected'], true) || (in_array($b->status, ['confirmed', 'awaiting_confirmation'], true) && ! $b->appointment_at->isFuture()))->values();
    $defaultTab = request()->query('tab', $activeBookings->isNotEmpty() ? 'up' : ($waitlistBookings->isNotEmpty() ? 'wl' : 'up'));
@endphp

<!-- Nowbat-Ara Remade My Bookings UI (نوبت‌های من + Segmented Tabs فعال | لیست انتظار | گذشته + Demo Cancellation Box) -->
<div class="max-w-[980px] mx-auto px-5 sm:px-8 py-10 space-y-6">
    <!-- Top Header Row matching Nowbat-Ara screenshot -->
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-[26px] sm:text-[32px] font-bold v-text">
            {{ __('app.nav_my_bookings') }}
        </h1>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('home') }}" class="v-btn-outline px-4 py-2 text-xs">
                {{ __('app.nav_home') }}
            </a>
            @if(config('app.demo_login_enabled'))
                <a href="{{ route('profile.edit') }}#role-switch-card"
                   title="{{ __('app.switch_role_demo') }}"
                   aria-label="{{ __('app.switch_role_demo') }}"
                   class="w-11 h-11 rounded-full border v-border-strong v-surface flex items-center justify-center v-text hover:border-[var(--v-acc)] transition">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 7h12l-3-3M17 17H5l3 3"/>
                    </svg>
                </a>
            @endif
        </div>
    </div>

    <!-- Segmented 3-Tab Pill Control (فعال | لیست انتظار | گذشته) -->
    <div class="na-seg" role="tablist">
        <button type="button" data-booking-tab="up" onclick="switchBookingTab('up')"
                class="{{ $defaultTab === 'up' ? 'is-on' : '' }}">
            {{ __('app.tab_active_bookings') }}{{ $activeBookings->count() > 0 ? ' (' . $activeBookings->count() . ')' : '' }}
        </button>
        <button type="button" data-booking-tab="wl" onclick="switchBookingTab('wl')"
                class="{{ $defaultTab === 'wl' ? 'is-on' : '' }}">
            {{ __('app.tab_waitlist_bookings') }}{{ $waitlistBookings->count() > 0 ? ' (' . $waitlistBookings->count() . ')' : '' }}
        </button>
        <button type="button" data-booking-tab="past" onclick="switchBookingTab('past')"
                class="{{ $defaultTab === 'past' ? 'is-on' : '' }}">
            {{ __('app.tab_past_bookings') }}{{ $pastBookings->count() > 0 ? ' (' . $pastBookings->count() . ')' : '' }}
        </button>
    </div>

    <!-- Toast Feedback for Demo Simulation -->
    <div id="demo-cancel-toast" class="hidden rounded-2xl border v-border-strong v-surface px-5 py-3.5 text-xs sm:text-sm v-acc-text">
        {{ __('app.simulate_cancel_toast') }}
    </div>

    <!-- TAB 1: Active Bookings (فعال) -->
    <div id="booking-pane-up" class="{{ $defaultTab === 'up' ? '' : 'hidden' }} space-y-4">
        @forelse($activeBookings as $booking)
            @include('customer.partials.booking-card', ['booking' => $booking])
        @empty
            <div class="py-12 px-4 text-center v-muted space-y-3">
                <svg class="mx-auto opacity-50" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="16" rx="3.5"/><path d="M8 3v4M16 3v4M3 10h18"/>
                </svg>
                <div class="text-sm">{{ __('app.empty_active_bookings') }}</div>
                <div class="pt-1">
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center v-btn-primary px-6 py-2.5 text-xs">
                        {{ __('app.all_salons_link') }}
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- TAB 2: Waiting List / Pending Deposit Slots (لیست انتظار) -->
    <div id="booking-pane-wl" class="{{ $defaultTab === 'wl' ? '' : 'hidden' }} space-y-4">
        @forelse($waitlistBookings as $booking)
            @include('customer.partials.booking-card', ['booking' => $booking])
        @empty
            <div class="py-12 px-4 text-center v-muted space-y-3">
                <svg class="mx-auto opacity-50" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                </svg>
                <div class="text-sm max-w-lg mx-auto leading-relaxed">{{ __('app.empty_waitlist_bookings') }}</div>
            </div>
        @endforelse
    </div>

    <!-- TAB 3: Past Bookings (گذشته) -->
    <div id="booking-pane-past" class="{{ $defaultTab === 'past' ? '' : 'hidden' }} space-y-4">
        @forelse($pastBookings as $booking)
            @include('customer.partials.booking-card', ['booking' => $booking])
        @empty
            <div class="py-12 px-4 text-center v-muted space-y-3">
                <svg class="mx-auto opacity-50" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="16" rx="3.5"/><path d="M8 3v4M16 3v4M3 10h18"/>
                </svg>
                <div class="text-sm">{{ __('app.empty_past_bookings') }}</div>
            </div>
        @endforelse
    </div>

    <!-- Dashed Demo Queue Box from Nowbat-Ara Screenshot (ابزار دمو) -->
    <div class="rounded-2xl border border-dashed v-border-strong p-5 space-y-3 mt-6">
        <div class="text-xs font-bold v-text">{{ __('app.demo_tools_title') }}</div>
        <p class="text-xs v-muted leading-relaxed">
            {{ __('app.demo_tools_desc') }}
        </p>
        <div>
            <button type="button" onclick="triggerDemoCancelNotice()"
                    class="px-4 py-2 rounded-xl text-xs font-semibold transition hover:opacity-85"
                    style="background: var(--v-acc-soft); color: var(--v-acc);">
                {{ __('app.simulate_cancel_btn') }}
            </button>
        </div>
    </div>
</div>

<script>
    function switchBookingTab(tab) {
        ['up', 'wl', 'past'].forEach(function (key) {
            var pane = document.getElementById('booking-pane-' + key);
            var btn = document.querySelector('[data-booking-tab="' + key + '"]');
            if (pane) pane.classList.toggle('hidden', key !== tab);
            if (btn) btn.classList.toggle('is-on', key === tab);
        });
    }

    function triggerDemoCancelNotice() {
        var el = document.getElementById('demo-cancel-toast');
        if (!el) return;
        el.classList.remove('hidden');
        setTimeout(function () {
            el.classList.add('hidden');
        }, 4500);
    }
</script>
@endsection
