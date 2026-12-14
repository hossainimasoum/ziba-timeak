@props(['bookings', 'statusRouteName'])

<div class="space-y-4">
    @forelse($bookings as $booking)
        <div class="rounded-[3px] border border-black/15 bg-white p-5 space-y-3">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-[3px] border border-black/20 bg-[#F7F7F7] px-2.5 py-1 text-xs font-mono text-[#0D0D0D]" dir="ltr">
                            {{ $booking->booking_code }}
                        </span>
                        <x-status-badge :status="$booking->status" />
                    </div>
                    <div class="mt-2.5 font-normal text-[#0D0D0D]">
                        {{ $booking->customer->name }} ({{ $booking->customer->phone }}) — {{ $booking->service?->displayName() }}
                    </div>
                    <div class="mt-1 text-xs text-[#666666] flex flex-wrap gap-3">
                        <span><span dir="ltr">{{ $booking->appointment_at->format('Y-m-d H:i') }}</span></span>
                        <span>{{ number_format((float) $booking->total_price) }}</span>
                        <span>{{ __('app.deposit_label') }}: {{ number_format((float) $booking->deposit_amount) }}</span>
                    </div>
                    @if($booking->customer_address)
                        <div class="mt-2 text-xs text-[#333333] bg-[#F7F7F7] border border-black/10 rounded-[3px] px-2.5 py-1 inline-block">
                            {{ __('app.client_address') }}: {{ $booking->customer_address }}
                        </div>
                    @endif
                    @if($booking->deposit_reference)
                        <div class="mt-2 text-xs text-[#444444]">
                            Ref: <span class="font-mono text-[#0D0D0D]" dir="ltr">{{ $booking->deposit_reference }}</span>
                            @if($booking->deposit_receipt_note)
                                — {{ $booking->deposit_receipt_note }}
                            @endif
                            @if($booking->deposit_receipt_path)
                                • <a href="{{ route('bookings.receipt', $booking) }}" target="_blank" class="underline text-[#0D0D0D]">{{ __('app.view_receipt') }}</a>
                            @endif
                        </div>
                    @endif
                </div>

                @if(! in_array($booking->status, ['completed', 'cancelled'], true))
                    <form method="POST" action="{{ route($statusRouteName, $booking) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="provider_note" value="{{ $booking->provider_note }}" placeholder="{{ __('app.provider_note_placeholder') }}"
                               class="vand-input px-3 py-1.5 text-xs">
                        @if(in_array($booking->status, ['pending_deposit', 'awaiting_confirmation'], true))
                            <button type="submit" name="action" value="confirm" class="rounded-[3px] bg-[#0D0D0D] px-3.5 py-1.5 text-xs font-normal text-white hover:bg-[#444444] transition">
                                {{ __('app.confirm_deposit_btn') }}
                            </button>
                        @endif
                        @if($booking->status === 'confirmed')
                            <button type="submit" name="action" value="complete" class="rounded-[3px] bg-[#0D0D0D] px-3.5 py-1.5 text-xs font-normal text-white hover:bg-[#444444] transition">
                                {{ __('app.mark_completed_btn') }}
                            </button>
                        @endif
                        <button type="submit" name="action" value="cancel" class="rounded-[3px] border border-black/25 bg-transparent px-3 py-1.5 text-xs text-[#555555] hover:border-black hover:text-[#0D0D0D] transition">
                            {{ __('app.reject_cancel_btn') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="rounded-[3px] border border-black/15 bg-white p-8 text-center text-sm text-[#666666]">
            {{ __('app.no_bookings_yet') }}
        </div>
    @endforelse
</div>
