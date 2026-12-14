@props(['bookings', 'statusRouteName'])

<div class="space-y-4">
    @forelse($bookings as $booking)
        <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm space-y-3">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-lg bg-stone-100 px-2.5 py-1 text-xs font-mono font-bold text-espresso" dir="ltr">
                            {{ $booking->booking_code }}
                        </span>
                        <x-status-badge :status="$booking->status" />
                    </div>
                    <div class="mt-2 font-bold text-espresso">
                        {{ $booking->customer->name }} ({{ $booking->customer->phone }}) — {{ $booking->service?->displayName() }}
                    </div>
                    <div class="mt-1 text-xs text-stone-600 flex flex-wrap gap-3">
                        <span>📅 <span dir="ltr">{{ $booking->appointment_at->format('Y-m-d H:i') }}</span></span>
                        <span>💰 {{ number_format((float) $booking->total_price) }}</span>
                        <span>🔒 {{ __('app.deposit_label') }}: {{ number_format((float) $booking->deposit_amount) }}</span>
                    </div>
                    @if($booking->customer_address)
                        <div class="mt-1 text-xs text-amber-900 bg-amber-50 rounded-lg px-2.5 py-1 inline-block">
                            📍 {{ __('app.client_address') }}: {{ $booking->customer_address }}
                        </div>
                    @endif
                    @if($booking->deposit_reference)
                        <div class="mt-1 text-xs text-sky-900">
                            Ref: <span class="font-mono font-bold" dir="ltr">{{ $booking->deposit_reference }}</span>
                            @if($booking->deposit_receipt_note)
                                — {{ $booking->deposit_receipt_note }}
                            @endif
                            @if($booking->deposit_receipt_path)
                                • <a href="{{ route('bookings.receipt', $booking) }}" target="_blank" class="underline font-semibold">{{ __('app.view_receipt') }}</a>
                            @endif
                        </div>
                    @endif
                </div>

                @if(! in_array($booking->status, ['completed', 'cancelled'], true))
                    <form method="POST" action="{{ route($statusRouteName, $booking) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="provider_note" value="{{ $booking->provider_note }}" placeholder="{{ __('app.provider_note_placeholder') }}"
                               class="rounded-xl border border-stone-300 px-3 py-1.5 text-xs">
                        @if(in_array($booking->status, ['pending_deposit', 'awaiting_confirmation'], true))
                            <button type="submit" name="action" value="confirm" class="rounded-xl bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-800">
                                {{ __('app.confirm_deposit_btn') }}
                            </button>
                        @endif
                        @if($booking->status === 'confirmed')
                            <button type="submit" name="action" value="complete" class="rounded-xl bg-espresso px-3 py-1.5 text-xs font-semibold text-white hover:bg-amber-900">
                                {{ __('app.mark_completed_btn') }}
                            </button>
                        @endif
                        <button type="submit" name="action" value="cancel" class="rounded-xl border border-rose-300 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-800 hover:bg-rose-100">
                            {{ __('app.reject_cancel_btn') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="rounded-3xl border border-stone-200 bg-white p-8 text-center text-sm text-stone-500">
            {{ __('app.no_bookings_yet') }}
        </div>
    @endforelse
</div>
