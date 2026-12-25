<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingWaitlist;
use App\Models\MobileStylist;
use App\Models\Salon;
use App\Models\Service;
use App\Services\WaitlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WaitlistController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'provider_type' => ['required', Rule::in(['salon', 'mobile_stylist'])],
            'provider_id' => ['required', 'integer'],
            'service_id' => ['required', 'integer'],
            'appointment_at' => ['required', 'date', 'after:now'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'customer_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $providerClass = $validated['provider_type'] === 'salon' ? Salon::class : MobileStylist::class;
        $ownerRelation = $providerClass === Salon::class ? 'owner' : 'user';
        $provider = $providerClass::where('id', $validated['provider_id'])
            ->where('status', 'approved')
            ->whereHas($ownerRelation, fn ($uq) => $uq->where('is_active', true))
            ->firstOrFail();

        if ($providerClass === MobileStylist::class && blank($validated['customer_address'] ?? null)) {
            return back()->withInput()->withErrors([
                'customer_address' => __('app.your_address_mobile'),
            ]);
        }

        $service = Service::where('id', $validated['service_id'])
            ->where('serviceable_type', $providerClass)
            ->where('serviceable_id', $provider->id)
            ->where('is_active', true)
            ->firstOrFail();

        $appointmentAt = Carbon::parse($validated['appointment_at']);

        $entry = WaitlistService::join(
            $request->user(),
            $provider,
            $service,
            $appointmentAt,
            $validated['customer_address'] ?? null,
            $validated['customer_notes'] ?? null
        );

        if (! $entry) {
            return redirect()->route('customer.bookings.index', ['tab' => 'wl'])
                ->with('error', __('app.waitlist_already_joined'));
        }

        return redirect()->route('customer.bookings.index', ['tab' => 'wl'])
            ->with('success', __('app.waitlist_joined_success', [
                'position' => $entry->queuePosition(),
                'time' => $appointmentAt->format('Y-m-d H:i'),
            ]));
    }

    public function confirm(Request $request, BookingWaitlist $waitlist): RedirectResponse
    {
        abort_unless((int) $waitlist->customer_id === (int) $request->user()->id, 403);

        // Task 9: Also block waitlist deposit conversion if customer already has another receipt pending review
        if ($pendingReview = Booking::pendingDepositReviewFor($request->user())) {
            return back()
                ->with('pending_booking_url', route('customer.bookings.index') . '#booking-' . $pendingReview->id)
                ->with('error', __('app.pending_deposit_review_block', ['code' => $pendingReview->booking_code]));
        }

        $validated = $request->validate([
            'deposit_reference' => ['nullable', 'string', 'max:120'],
            'deposit_receipt_note' => ['nullable', 'string', 'max:500'],
            'deposit_receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,pdf', 'max:15360'],
        ]);

        $receiptPath = null;
        if ($request->hasFile('deposit_receipt')) {
            $receiptPath = $request->file('deposit_receipt')->store('receipts', 'local');
        }

        $booking = WaitlistService::confirmOffer($request->user(), $waitlist, $validated, $receiptPath);

        if (! $booking) {
            if ($receiptPath) {
                Storage::disk('local')->delete($receiptPath);
            }

            return redirect()->route('customer.bookings.index', ['tab' => 'wl'])
                ->with('error', __('app.waitlist_offer_expired_error'));
        }

        return redirect()->route('customer.bookings.index')
            ->with('success', __('app.waitlist_offer_confirmed_success', ['code' => $booking->booking_code]));
    }

    public function destroy(Request $request, BookingWaitlist $waitlist): RedirectResponse
    {
        abort_unless((int) $waitlist->customer_id === (int) $request->user()->id, 403);

        if (in_array($waitlist->status, [BookingWaitlist::STATUS_WAITING, BookingWaitlist::STATUS_OFFERED], true)) {
            WaitlistService::leave($request->user(), $waitlist);
        }

        return redirect()->route('customer.bookings.index', ['tab' => 'wl'])
            ->with('success', __('app.waitlist_left_success'));
    }
}
