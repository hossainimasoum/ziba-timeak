@extends('layouts.app')

@section('title', __('app.my_bookings_title'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl sm:text-3xl font-bold text-espresso">{{ __('app.my_bookings_title') }}</h1>
        <a href="{{ route('home') }}" class="inline-flex items-center rounded-xl bg-espresso px-4 py-2 text-xs font-semibold text-white hover:bg-amber-900 transition">
            {{ __('app.nav_explore') }}
        </a>
    </div>

    @forelse($bookings as $booking)
        <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-lg bg-stone-100 px-2.5 py-1 text-xs font-mono font-bold text-espresso" dir="ltr">
                            {{ $booking->booking_code }}
                        </span>
                        <x-status-badge :status="$booking->status" />
                    </div>
                    <h2 class="mt-2 text-lg font-bold text-espresso">
                        {{ $booking->bookable?->displayName() }} — {{ $booking->service?->displayName() }}
                    </h2>
                    <div class="mt-1 text-xs text-stone-600 flex flex-wrap gap-3">
                        <span>📅 <span dir="ltr">{{ $booking->appointment_at->format('Y-m-d H:i') }}</span></span>
                        <span>💰 {{ __('app.price_label') }}: <strong>{{ number_format((float) $booking->total_price) }}</strong></span>
                        <span>🔒 {{ __('app.deposit_label') }}: <strong>{{ number_format((float) $booking->deposit_amount) }}</strong></span>
                    </div>
                    @if($booking->customer_address)
                        <div class="mt-1 text-xs text-stone-500">{{ __('app.client_address') }}: {{ $booking->customer_address }}</div>
                    @endif
                    @if($booking->deposit_reference)
                        <div class="mt-1 text-xs text-emerald-800">
                            Ref: <span class="font-mono font-semibold" dir="ltr">{{ $booking->deposit_reference }}</span>
                            @if($booking->deposit_receipt_path)
                                • <a href="{{ route('bookings.receipt', $booking) }}" target="_blank" class="underline font-semibold">{{ __('app.view_receipt') }}</a>
                            @endif
                        </div>
                    @endif
                    @if($booking->provider_note)
                        <div class="mt-2 rounded-xl bg-stone-50 border border-stone-200 px-3 py-2 text-xs text-stone-700">
                            {{ $booking->provider_note }}
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    @if($booking->canBeCancelledByCustomer())
                        <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}"
                              onsubmit="return confirm('{{ __('app.confirm_cancel_booking') }}')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-xl border border-rose-300 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-800 hover:bg-rose-100 transition">
                                {{ __('app.cancel_booking') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Submit / Update Deposit Reference -->
            @if(in_array($booking->status, ['pending_deposit', 'awaiting_confirmation'], true))
                <div class="rounded-2xl bg-sand/60 border border-amber-200 p-4">
                    <div class="text-xs font-bold text-amber-900 mb-2">{{ __('app.submit_deposit_title') }}</div>
                    @if($booking->bookable?->deposit_card_info)
                        <p class="text-xs text-stone-700 mb-3">{{ $booking->bookable->deposit_card_info }}</p>
                    @endif
                    <form method="POST" action="{{ route('customer.bookings.deposit', $booking) }}" enctype="multipart/form-data"
                          class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-700 mb-1">{{ __('app.deposit_reference_label') }}</label>
                            <input type="text" name="deposit_reference" value="{{ $booking->deposit_reference }}" required dir="ltr"
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-700 mb-1">{{ __('app.deposit_receipt_note_label') }}</label>
                            <input type="text" name="deposit_receipt_note" value="{{ $booking->deposit_receipt_note }}"
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-700 mb-1">{{ __('app.deposit_receipt_file_label') }}</label>
                            <input type="file" name="deposit_receipt" accept=".jpg,.jpeg,.png,.webp,.pdf" class="w-full text-xs">
                        </div>
                        <button type="submit" class="rounded-xl bg-amber-700 px-4 py-2 text-xs font-semibold text-white hover:bg-amber-800 transition">
                            {{ __('app.submit_deposit_btn') }}
                        </button>
                    </form>
                </div>
            @endif

            <!-- Leave Review -->
            @if($booking->canBeReviewed())
                <div class="rounded-2xl bg-ivory border border-stone-200 p-4">
                    <div class="text-xs font-bold text-espresso mb-2">{{ __('app.leave_review') }}</div>
                    <form method="POST" action="{{ route('customer.bookings.review', $booking) }}"
                          class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-700 mb-1">{{ __('app.rating_label') }}</label>
                            <select name="rating" required class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-xs">
                                @for($r = 5; $r >= 1; $r--)
                                    <option value="{{ $r }}">{{ $r }} ★</option>
                                @endfor
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-semibold text-stone-700 mb-1">{{ __('app.comment_label') }}</label>
                            <input type="text" name="comment" class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-xs">
                        </div>
                        <button type="submit" class="rounded-xl bg-espresso px-4 py-2 text-xs font-semibold text-white hover:bg-amber-900 transition">
                            {{ __('app.submit_review') }}
                        </button>
                    </form>
                </div>
            @elseif($booking->review)
                <div class="rounded-2xl bg-emerald-50/70 border border-emerald-200 px-4 py-3 text-xs flex items-center justify-between">
                    <span>{{ $booking->review->comment ?: __('app.review_submitted_success') }}</span>
                    <x-star-rating :rating="$booking->review->rating" />
                </div>
            @endif
        </div>
    @empty
        <div class="rounded-3xl border border-stone-200 bg-white p-10 text-center text-sm text-stone-600">
            {{ __('app.no_bookings_yet') }}
        </div>
    @endforelse
</div>
@endsection
