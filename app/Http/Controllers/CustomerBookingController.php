<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MobileStylist;
use App\Models\Review;
use App\Models\Salon;
use App\Models\Service;
use App\Services\PlatformNotifier;
use App\Services\SlotAvailabilityService;
use App\Services\WaitlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerBookingController extends Controller
{
    public function index(Request $request): View
    {
        WaitlistService::expireOffersIfAny();

        $bookings = $request->user()
            ->bookings()
            ->with(['bookable', 'service', 'review', 'messages'])
            ->latest()
            ->get();

        $waitlistEntries = $request->user()
            ->waitlistEntries()
            ->with(['bookable', 'service', 'convertedBooking'])
            ->get();

        return view('customer.bookings', compact('bookings', 'waitlistEntries'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Task 9: Block new bookings while customer has a deposit receipt awaiting review
        if ($pendingReview = Booking::pendingDepositReviewFor($request->user())) {
            return back()
                ->withInput()
                ->with('pending_booking_url', route('customer.bookings.index') . '#booking-' . $pendingReview->id)
                ->with('error', __('app.pending_deposit_review_block', ['code' => $pendingReview->booking_code]));
        }

        $validated = $request->validate([
            'provider_type' => ['required', Rule::in(['salon', 'mobile_stylist'])],
            'provider_id' => ['required', 'integer'],
            'service_id' => ['required', 'integer'],
            'appointment_at' => ['required', 'date', 'after:now'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'customer_notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['nullable', Rule::in(['sandbox', 'manual'])],
            'deposit_reference' => ['nullable', 'string', 'max:120'],
            'deposit_receipt_note' => ['nullable', 'string', 'max:500'],
            'deposit_receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,pdf', 'max:15360'],
        ]);

        $providerClass = $validated['provider_type'] === 'salon' ? Salon::class : MobileStylist::class;
        $ownerRelation = $providerClass === Salon::class ? 'owner' : 'user';
        $provider = $providerClass::where('id', $validated['provider_id'])
            ->where('status', 'approved')
            ->whereHas($ownerRelation, fn ($uq) => $uq->where('is_active', true))
            ->firstOrFail();

        if ($provider instanceof MobileStylist && ! $provider->is_available) {
            return back()->withInput()->withErrors([
                'appointment_at' => __('app.unavailable_now'),
            ]);
        }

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

        if ($provider->hasReachedDailyLimitOn($appointmentAt)) {
            $limitKey = $provider instanceof Salon ? 'app.salon_daily_limit_reached' : 'app.stylist_daily_limit_reached';
            $defaultLimit = $provider instanceof Salon ? 20 : 5;

            return back()->withInput()->withErrors([
                'appointment_at' => __($limitKey, [
                    'limit' => $provider->dailyBookingLimit() ?? $defaultLimit,
                    'date' => $appointmentAt->format('Y-m-d'),
                ]),
            ]);
        }

        $receiptPath = null;
        if ($request->hasFile('deposit_receipt')) {
            $receiptPath = $request->file('deposit_receipt')->store('receipts', 'local');
        }

        $travelFee = $providerClass === MobileStylist::class ? (float) $provider->travel_fee : 0.0;
        $totalPrice = (float) $service->price + $travelFee;
        $hasDeposit = filled($validated['deposit_reference'] ?? null) || $receiptPath !== null;
        $code = 'BK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

        $booking = DB::transaction(function () use ($providerClass, $provider, $service, $appointmentAt, $validated, $request, $totalPrice, $receiptPath, $hasDeposit, $code) {
            $lockedProvider = $providerClass::where('id', $provider->id)->lockForUpdate()->firstOrFail();

            if (SlotAvailabilityService::hasConflict($lockedProvider, $appointmentAt, (int) $service->duration_minutes)) {
                return null;
            }

            return Booking::create([
                'booking_code' => $code,
                'customer_id' => $request->user()->id,
                'bookable_type' => $providerClass,
                'bookable_id' => $lockedProvider->id,
                'service_id' => $service->id,
                'appointment_at' => $appointmentAt,
                'customer_address' => $validated['customer_address'] ?? null,
                'customer_notes' => $validated['customer_notes'] ?? null,
                'total_price' => $totalPrice,
                'deposit_amount' => $service->deposit_amount,
                'deposit_reference' => $validated['deposit_reference'] ?? null,
                'deposit_receipt_note' => $validated['deposit_receipt_note'] ?? null,
                'deposit_receipt_path' => $receiptPath,
                'deposit_submitted_at' => $hasDeposit ? now() : null,
                'status' => $hasDeposit ? Booking::STATUS_AWAITING_CONFIRMATION : Booking::STATUS_PENDING_DEPOSIT,
            ]);
        });

        if (! $booking) {
            if ($receiptPath) {
                Storage::disk('local')->delete($receiptPath);
            }

            return back()->withInput()->withErrors([
                'appointment_at' => __('app.slot_already_booked'),
            ]);
        }

        if ($providerUser = $booking->providerUser()) {
            PlatformNotifier::sendBookingUpdate($booking, $providerUser, 'created');
        }
        PlatformNotifier::sendBookingUpdate($booking, $request->user(), 'created');

        if (($validated['payment_method'] ?? null) === 'sandbox' && ! $hasDeposit) {
            return redirect()->route('customer.sandbox.show', $booking);
        }

        $messageKey = $hasDeposit ? 'app.booking_created_awaiting' : 'app.booking_created_pending';

        return redirect()->route('customer.bookings.index')
            ->with('success', __($messageKey, ['code' => $code]));
    }

    public function submitDeposit(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless((int) $booking->customer_id === (int) $request->user()->id, 403);

        if (! in_array($booking->status, [Booking::STATUS_PENDING_DEPOSIT, Booking::STATUS_DEPOSIT_REJECTED, Booking::STATUS_AWAITING_CONFIRMATION], true)) {
            abort(422);
        }

        $validated = $request->validate([
            'deposit_reference' => ['required', 'string', 'max:120'],
            'deposit_receipt_note' => ['nullable', 'string', 'max:500'],
            'deposit_receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,pdf', 'max:15360'],
        ]);

        $receiptPath = $booking->deposit_receipt_path;
        if ($request->hasFile('deposit_receipt')) {
            $receiptPath = $request->file('deposit_receipt')->store('receipts', 'local');
        }

        $booking->update([
            'deposit_reference' => $validated['deposit_reference'],
            'deposit_receipt_note' => $validated['deposit_receipt_note'] ?? $booking->deposit_receipt_note,
            'deposit_receipt_path' => $receiptPath,
            'deposit_submitted_at' => now(),
            'status' => Booking::STATUS_AWAITING_CONFIRMATION,
        ]);

        if ($providerUser = $booking->providerUser()) {
            PlatformNotifier::sendBookingUpdate($booking->fresh(), $providerUser, 'deposit_submitted');
        }

        return back()->with('success', __('app.deposit_submitted_success'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless((int) $booking->customer_id === (int) $request->user()->id, 403);

        if (! $booking->canBeCancelledByCustomer()) {
            return back()->with('error', __('app.unauthorized_action'));
        }

        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_by' => 'customer',
            'cancelled_at' => now(),
        ]);

        if ($providerUser = $booking->providerUser()) {
            try {
                PlatformNotifier::sendBookingUpdate($booking->fresh(), $providerUser, 'cancelled');
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Cancellation provider email failed.', ['error' => $e->getMessage()]);
            }
        }

        if ($booking->bookable) {
            WaitlistService::handleCancellationAndShift($booking->bookable, $booking->appointment_at);
        }

        return back()->with('success', __('app.booking_cancelled_success'));
    }

    public function storeReview(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless((int) $booking->customer_id === (int) $request->user()->id, 403);

        if (! $booking->canBeReviewed()) {
            return back()->with('error', __('app.unauthorized_action'));
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'customer_id' => $request->user()->id,
            'reviewable_type' => $booking->bookable_type,
            'reviewable_id' => $booking->bookable_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'is_visible' => true,
        ]);

        return back()->with('success', __('app.review_submitted_success'));
    }

    public function downloadReceipt(Request $request, Booking $booking): StreamedResponse
    {
        $user = $request->user();
        $isCustomer = (int) $booking->customer_id === (int) $user->id;
        $isAdmin = $user->isAdminOrOwner();
        $isOwner = false;

        if ($booking->bookable_type === Salon::class) {
            $isOwner = (int) $booking->bookable?->owner_id === (int) $user->id;
        } elseif ($booking->bookable_type === MobileStylist::class) {
            $isOwner = (int) $booking->bookable?->user_id === (int) $user->id;
        }

        abort_unless($isCustomer || $isOwner || $isAdmin, 403);
        abort_unless($booking->deposit_receipt_path && Storage::disk('local')->exists($booking->deposit_receipt_path), 404);

        return Storage::disk('local')->response($booking->deposit_receipt_path);
    }
}
