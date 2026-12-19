<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Booking;
use App\Models\MobileStylist;
use App\Models\Salon;
use App\Services\PlatformNotifier;
use App\Services\WaitlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

trait ManagesProviderBookings
{
    abstract protected function ownedProvider(Request $request): Salon|MobileStylist|null;

    public function updateBookingStatus(Request $request, Booking $booking): RedirectResponse
    {
        $provider = $this->ownedProvider($request);
        abort_unless($provider !== null, 403);
        abort_unless(
            $booking->bookable_type === $provider::class && (int) $booking->bookable_id === (int) $provider->id,
            403
        );

        $validated = $request->validate([
            'action' => ['required', Rule::in(['confirm', 'complete', 'cancel', 'reject_deposit'])],
            'provider_note' => ['nullable', 'string', 'max:500'],
        ]);

        $updates = ['provider_note' => $validated['provider_note'] ?? $booking->provider_note];
        $flashKey = 'app.booking_updated_success';

        if ($validated['action'] === 'confirm') {
            $updates['status'] = Booking::STATUS_CONFIRMED;
            $eventKey = 'confirmed';
        } elseif ($validated['action'] === 'complete') {
            $updates['status'] = Booking::STATUS_COMPLETED;
            $eventKey = 'completed';
        } elseif ($validated['action'] === 'reject_deposit') {
            $updates['status'] = Booking::STATUS_DEPOSIT_REJECTED;
            $updates['deposit_submitted_at'] = null;
            $eventKey = 'deposit_rejected';
            $flashKey = 'app.deposit_rejected_success';
        } else {
            $updates['status'] = Booking::STATUS_CANCELLED;
            $updates['cancelled_by'] = 'provider';
            $updates['cancelled_at'] = now();
            $eventKey = 'cancelled';
        }

        $booking->update($updates);

        if ($booking->customer) {
            try {
                PlatformNotifier::sendBookingUpdate($booking->fresh(), $booking->customer, $eventKey);
            } catch (\Throwable $e) {
                Log::warning('Provider booking status email failed.', ['error' => $e->getMessage()]);
            }
        }

        if ($validated['action'] === 'cancel' && $booking->bookable) {
            WaitlistService::handleCancellationAndShift($booking->bookable, $booking->appointment_at);
        }

        return back()->with('success', __($flashKey));
    }
}
