<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Booking;
use App\Models\MobileStylist;
use App\Models\Salon;
use App\Services\PlatformNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            'action' => ['required', Rule::in(['confirm', 'complete', 'cancel'])],
            'provider_note' => ['nullable', 'string', 'max:500'],
        ]);

        $updates = ['provider_note' => $validated['provider_note'] ?? $booking->provider_note];

        if ($validated['action'] === 'confirm') {
            $updates['status'] = Booking::STATUS_CONFIRMED;
            $eventKey = 'confirmed';
        } elseif ($validated['action'] === 'complete') {
            $updates['status'] = Booking::STATUS_COMPLETED;
            $eventKey = 'completed';
        } else {
            $updates['status'] = Booking::STATUS_CANCELLED;
            $updates['cancelled_by'] = 'provider';
            $updates['cancelled_at'] = now();
            $eventKey = 'cancelled';
        }

        $booking->update($updates);

        if ($booking->customer) {
            PlatformNotifier::sendBookingUpdate($booking->fresh(), $booking->customer, $eventKey);
        }

        return back()->with('success', __('app.booking_updated_success'));
    }
}
