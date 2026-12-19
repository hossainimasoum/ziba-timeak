@props(['bookings', 'statusRouteName'])

<div class="space-y-4">
    @forelse($bookings as $booking)
        <div id="booking-{{ $booking->id }}" class="v-card p-5 space-y-3">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-[3px] border v-border v-surface-band px-2.5 py-1 text-xs font-mono v-text" dir="ltr">
                            {{ $booking->booking_code }}
                        </span>
                        <x-status-badge :status="$booking->status" />
                    </div>
                    <div class="mt-2.5 font-normal v-text">
                        {{ $booking->customer->name }} ({{ $booking->customer->phone }}) — {{ $booking->service?->displayName() }}
                    </div>
                    <div class="mt-1 text-xs v-muted flex flex-wrap gap-3">
                        <span><span dir="ltr">{{ $booking->appointment_at->format('Y-m-d H:i') }}</span></span>
                        <span>{{ number_format((float) $booking->total_price) }} {{ __('app.currency') }}</span>
                        <span>{{ __('app.deposit_label') }}: {{ number_format((float) $booking->deposit_amount) }} {{ __('app.currency') }}</span>
                    </div>
                    @if($booking->customer_address)
                        <div class="mt-2 text-xs v-text-secondary v-surface-band border v-border rounded-[3px] px-2.5 py-1 inline-block">
                            {{ __('app.client_address') }}: {{ $booking->customer_address }}
                        </div>
                    @endif
                    @if($booking->deposit_reference)
                        <div class="mt-2 text-xs v-text-secondary">
                            Ref: <span class="font-mono v-text" dir="ltr">{{ $booking->deposit_reference }}</span>
                            @if($booking->deposit_receipt_note)
                                — {{ $booking->deposit_receipt_note }}
                            @endif
                            @if($booking->deposit_receipt_path)
                                • <a href="{{ route('bookings.receipt', $booking) }}" target="_blank" class="underline v-text">{{ __('app.view_receipt') }}</a>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @php $unread = $booking->unreadMessagesCountFor(auth()->id()); @endphp
                    <a href="{{ route('bookings.chat.show', $booking) }}" class="v-btn-outline px-3 py-1.5 text-xs inline-flex items-center gap-1.5">
                        <span>{{ __('app.chat_call_btn') }}</span>
                        @if($unread > 0)
                            <span class="rounded-full v-btn-primary px-1.5 py-0.5 text-[10px]">{{ $unread }}</span>
                        @endif
                    </a>
                    @if(! in_array($booking->status, ['completed', 'cancelled'], true))
                        <form method="POST" action="{{ route($statusRouteName, $booking) }}" class="flex flex-wrap items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="provider_note" value="{{ $booking->provider_note }}" placeholder="{{ __('app.provider_note_placeholder') }}"
                                   class="vand-input px-3 py-1.5 text-xs">
                            @if(in_array($booking->status, ['pending_deposit', 'awaiting_confirmation', 'deposit_rejected'], true))
                                <button type="submit" name="action" value="confirm" class="v-btn-primary px-3.5 py-1.5 text-xs font-normal">
                                    {{ __('app.confirm_deposit_btn') }}
                                </button>
                            @endif
                            @if($booking->status === 'awaiting_confirmation')
                                <button type="submit" name="action" value="reject_deposit" class="v-btn-outline px-3 py-1.5 text-xs" style="color:var(--warn);border-color:rgba(226,182,99,.45)">
                                    {{ __('app.reject_deposit_btn') }}
                                </button>
                            @endif
                            @if($booking->status === 'confirmed')
                                <button type="submit" name="action" value="complete" class="v-btn-primary px-3.5 py-1.5 text-xs font-normal">
                                    {{ __('app.mark_completed_btn') }}
                                </button>
                            @endif
                            <button type="submit" name="action" value="cancel" class="v-btn-outline px-3 py-1.5 text-xs">
                                {{ __('app.reject_cancel_btn') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="v-card p-8 text-center text-sm v-muted">
            {{ __('app.no_bookings_yet') }}
        </div>
    @endforelse
</div>
