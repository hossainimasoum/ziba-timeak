@extends('layouts.app')

@section('title', __('app.nav_my_bookings'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'fa';
    $waitlistEntries = $waitlistEntries ?? collect();
    $activeBookings = $bookings->filter(fn ($b) => in_array($b->status, ['confirmed', 'awaiting_confirmation', 'pending_deposit', 'deposit_rejected'], true) && $b->appointment_at->isFuture())->values();
    $pastBookings = $bookings->filter(fn ($b) => in_array($b->status, ['completed', 'cancelled', 'rejected'], true) || (in_array($b->status, ['confirmed', 'awaiting_confirmation', 'pending_deposit', 'deposit_rejected'], true) && ! $b->appointment_at->isFuture()))->values();
    $activeWaitlistCount = $waitlistEntries->whereIn('status', ['waiting', 'offered'])->count();
    $defaultTab = request()->query('tab', $activeBookings->isNotEmpty() ? 'up' : ($activeWaitlistCount > 0 ? 'wl' : 'up'));
    if ($defaultTab === 'waitlist') {
        $defaultTab = 'wl';
    }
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

    <div class="seg">
        <button type="button" data-bt="up" onclick="switchBookingTab('up')" class="tap {{ $defaultTab === 'up' ? 'on' : '' }}">
            {{ __('app.tab_active_bookings') }}{{ $activeBookings->count() > 0 ? ' (' . $activeBookings->count() . ')' : '' }}
        </button>
        <button type="button" data-bt="wl" onclick="switchBookingTab('wl')" class="tap {{ $defaultTab === 'wl' ? 'on' : '' }}">
            {{ __('app.tab_waitlist_bookings') }}{{ $waitlistEntries->count() > 0 ? ' (' . $waitlistEntries->count() . ')' : '' }}
        </button>
        <button type="button" data-bt="past" onclick="switchBookingTab('past')" class="tap {{ $defaultTab === 'past' ? 'on' : '' }}">
            {{ __('app.tab_past_bookings') }}{{ $pastBookings->count() > 0 ? ' (' . $pastBookings->count() . ')' : '' }}
        </button>
    </div>

    <div id="booking-pane-up" class="space-y-4 {{ $defaultTab === 'up' ? '' : 'hidden' }}">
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

    <div id="booking-pane-wl" class="space-y-4 {{ $defaultTab === 'wl' ? '' : 'hidden' }}">
        @forelse($waitlistEntries as $entry)
            <div id="waitlist-{{ $entry->id }}" class="v-card p-5 space-y-4" style="{{ $entry->isOfferActive() ? 'border-color:var(--acc);' : '' }}">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$entry->status" />
                            @if(in_array($entry->status, ['waiting', 'offered'], true))
                                <span class="tag">{{ __('app.waitlist_position_label', ['position' => $entry->queuePosition()]) }}</span>
                            @endif
                        </div>
                        <div class="b" style="margin-top:10px">
                            {{ $entry->bookable?->displayName() }} — {{ $entry->service?->displayName() }}
                        </div>
                        <div class="mute sm" style="margin-top:4px">
                            <span dir="ltr">{{ $entry->appointment_at->format('Y-m-d H:i') }}</span>
                            @if($entry->service)
                                • {{ number_format((float) $entry->service->price) }} {{ __('app.currency') }}
                                • {{ __('app.deposit_label') }}: {{ number_format((float) $entry->service->deposit_amount) }} {{ __('app.currency') }}
                            @endif
                        </div>
                    </div>

                    @if(in_array($entry->status, ['waiting', 'offered'], true))
                        <form method="POST" action="{{ route('customer.waitlist.destroy', $entry) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn ghost s tap" style="color:var(--bad);border-color:rgba(232,131,127,.4)">
                                {{ __('app.waitlist_leave_btn') }}
                            </button>
                        </form>
                    @endif
                </div>

                @if($entry->isOfferActive())
                    <div class="rounded-2xl v-surface-alt border p-4 space-y-3" style="border-color:var(--acc)">
                        <div class="sm b" style="color:var(--acc)">
                            {{ __('app.waitlist_offer_banner', ['until' => $entry->offer_expires_at->format('Y-m-d H:i')]) }}
                        </div>
                        @if($entry->bookable?->deposit_card_info)
                            <div class="mute sm">{{ $entry->bookable->deposit_card_info }}</div>
                        @endif
                        <form method="POST" action="{{ route('customer.waitlist.confirm', $entry) }}" enctype="multipart/form-data"
                              class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                            @csrf
                            <div>
                                <label class="block text-[11px] v-muted mb-1">{{ $isRtl ? 'تصویر رسید بیعانه (الزامی) *' : 'Advance Receipt Photo (Required) *' }}</label>
                                <input type="file" name="deposit_receipt" required accept=".jpg,.jpeg,.png,.webp,.gif,.pdf" class="w-full text-xs v-muted">
                            </div>
                            <div>
                                <label class="block text-[11px] v-muted mb-1">{{ __('app.deposit_reference_label') }} ({{ $isRtl ? 'اختیاری' : 'Optional' }})</label>
                                <input type="text" name="deposit_reference" dir="ltr" placeholder="TRX-123456" class="w-full vand-input px-3 py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] v-muted mb-1">{{ __('app.deposit_receipt_note_label') }}</label>
                                <input type="text" name="deposit_receipt_note" class="w-full vand-input px-3 py-2 text-xs">
                            </div>
                            <button type="submit" class="v-btn-primary px-4 py-2.5 text-xs">
                                {{ __('app.waitlist_confirm_deposit_btn') }}
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <div class="empty">
                <svg class="ic" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                <div>{{ __('app.waitlist_empty') }}</div>
            </div>
        @endforelse
    </div>

    <div id="booking-pane-past" class="space-y-4 {{ $defaultTab === 'past' ? '' : 'hidden' }}">
        @forelse($pastBookings as $booking)
            @include('customer.partials.booking-card', ['booking' => $booking])
        @empty
            <div class="empty">
                <svg class="ic" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="16" rx="3.5"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                <div>{{ __('app.empty_past_bookings') }}</div>
            </div>
        @endforelse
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
</script>
@endsection
