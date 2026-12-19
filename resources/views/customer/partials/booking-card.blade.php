<div id="booking-{{ $booking->id }}" class="v-card p-5 sm:p-6 space-y-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="rounded-full border v-border v-surface-band px-3 py-1 text-xs font-mono v-text" dir="ltr">
                    {{ $booking->booking_code }}
                </span>
                <x-status-badge :status="$booking->status" />
            </div>
            <h2 class="mt-3 text-lg font-medium v-text">
                {{ $booking->bookable?->displayName() }} — {{ $booking->service?->displayName() }}
            </h2>
            <div class="mt-1.5 text-xs v-muted flex flex-wrap gap-4">
                <span><span dir="ltr">{{ $booking->appointment_at->format('Y-m-d H:i') }}</span></span>
                <span>{{ __('app.price_label') }}: <strong class="v-text font-semibold">{{ number_format((float) $booking->total_price) }} {{ __('app.currency') }}</strong></span>
                <span>{{ __('app.deposit_label') }}: <strong class="v-acc-text font-semibold">{{ number_format((float) $booking->deposit_amount) }} {{ __('app.currency') }}</strong></span>
            </div>
            @if($booking->customer_address)
                <div class="mt-1.5 text-xs v-text-secondary">{{ __('app.client_address') }}: {{ $booking->customer_address }}</div>
            @endif
            @if($booking->deposit_reference)
                <div class="mt-1.5 text-xs v-text-secondary">
                    Ref: <span class="font-mono v-text" dir="ltr">{{ $booking->deposit_reference }}</span>
                    @if($booking->deposit_receipt_path)
                        • <a href="{{ route('bookings.receipt', $booking) }}" target="_blank" class="underline v-acc-text">{{ __('app.view_receipt') }}</a>
                    @endif
                </div>
            @endif
            @if($booking->provider_note)
                <div class="mt-3 rounded-xl v-surface-alt border v-border px-3.5 py-2.5 text-xs v-text-secondary">
                    {{ $booking->provider_note }}
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @php $unread = $booking->unreadMessagesCountFor(auth()->id()); @endphp
            <a href="{{ route('bookings.chat.show', $booking) }}" class="v-btn-primary px-4 py-2 text-xs inline-flex items-center gap-1.5">
                <span>{{ __('app.chat_call_btn') }}</span>
                @if($unread > 0)
                    <span class="rounded-full bg-black/20 px-1.5 py-0.5 text-[10px] font-bold">{{ $unread }}</span>
                @endif
            </a>
            @if($booking->canBeCancelledByCustomer())
                <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}"
                      onsubmit="return confirm('{{ __('app.confirm_cancel_booking') }}')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="v-btn-outline px-4 py-2 text-xs">
                        {{ __('app.cancel_booking') }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(in_array($booking->status, ['pending_deposit', 'deposit_rejected', 'awaiting_confirmation'], true))
        <div class="rounded-2xl v-surface-alt border v-border p-4">
            @if($booking->status === 'deposit_rejected')
                <div class="row" style="border-color:var(--bad);margin-bottom:12px">
                    <span class="tag bad">!</span>
                    <span class="sm" style="color:var(--bad)">{{ __('app.deposit_rejected_notice') }}</span>
                </div>
            @endif
            <div class="text-xs font-semibold v-text mb-2">{{ __('app.submit_deposit_title') }}</div>
            @if($booking->bookable?->deposit_card_info)
                <p class="text-xs v-muted mb-3">{{ $booking->bookable->deposit_card_info }}</p>
            @endif
            <form method="POST" action="{{ route('customer.bookings.deposit', $booking) }}" enctype="multipart/form-data"
                  class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-[11px] v-muted mb-1">{{ __('app.deposit_reference_label') }}</label>
                    <input type="text" name="deposit_reference" value="{{ $booking->deposit_reference }}" required dir="ltr" class="w-full vand-input px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] v-muted mb-1">{{ __('app.deposit_receipt_note_label') }}</label>
                    <input type="text" name="deposit_receipt_note" value="{{ $booking->deposit_receipt_note }}" class="w-full vand-input px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] v-muted mb-1">{{ __('app.deposit_receipt_file_label') }}</label>
                    <input type="file" name="deposit_receipt" accept=".jpg,.jpeg,.png,.webp,.pdf" class="w-full text-xs v-muted">
                </div>
                <button type="submit" class="v-btn-primary px-4 py-2.5 text-xs">
                    {{ __('app.submit_deposit_btn') }}
                </button>
            </form>
        </div>
    @endif

    @if($booking->canBeReviewed())
        <div class="rounded-2xl v-surface-alt border v-border p-4">
            <div class="text-xs font-semibold v-text mb-2">{{ __('app.leave_review') }}</div>
            <form method="POST" action="{{ route('customer.bookings.review', $booking) }}"
                  class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-[11px] v-muted mb-1">{{ __('app.rating_label') }}</label>
                    <select name="rating" required class="w-full vand-input px-3 py-2 text-xs">
                        @for($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}">{{ $r }} ★</option>
                        @endfor
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] v-muted mb-1">{{ __('app.comment_label') }}</label>
                    <input type="text" name="comment" class="w-full vand-input px-3 py-2 text-xs">
                </div>
                <button type="submit" class="v-btn-primary px-4 py-2.5 text-xs">
                    {{ __('app.submit_review') }}
                </button>
            </form>
        </div>
    @elseif($booking->review)
        <div class="rounded-2xl v-surface-alt border v-border px-4 py-3 text-xs flex items-center justify-between v-text-secondary">
            <span>{{ $booking->review->comment ?: __('app.review_submitted_success') }}</span>
            <x-star-rating :rating="$booking->review->rating" />
        </div>
    @endif
</div>
