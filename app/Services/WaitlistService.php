<?php

namespace App\Services;

use App\Mail\WaitlistSlotOfferedMail;
use App\Models\Booking;
use App\Models\BookingWaitlist;
use App\Models\MobileStylist;
use App\Models\Salon;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class WaitlistService
{
    public static function offerHoldHours(): int
    {
        return max(1, (int) config('app.waitlist_offer_hours', 5));
    }

    public static function join(
        User $customer,
        Salon|MobileStylist $provider,
        Service $service,
        Carbon $appointmentAt,
        ?string $address = null,
        ?string $notes = null,
    ): ?BookingWaitlist {
        $existing = BookingWaitlist::query()
            ->where('customer_id', $customer->id)
            ->where('bookable_type', $provider::class)
            ->where('bookable_id', $provider->id)
            ->where('appointment_at', $appointmentAt)
            ->whereIn('status', [BookingWaitlist::STATUS_WAITING, BookingWaitlist::STATUS_OFFERED])
            ->first();

        if ($existing) {
            return null;
        }

        return BookingWaitlist::create([
            'customer_id' => $customer->id,
            'bookable_type' => $provider::class,
            'bookable_id' => $provider->id,
            'service_id' => $service->id,
            'appointment_at' => $appointmentAt,
            'customer_address' => $address,
            'customer_notes' => $notes,
            'status' => BookingWaitlist::STATUS_WAITING,
        ]);
    }

    /**
     * When a booking is cancelled, shift later same-day active bookings earlier by one slot
     * so the freed spot opens at the end of the reserved list, then offer that spot to waitlist #1.
     */
    public static function handleCancellationAndShift(Salon|MobileStylist $provider, Carbon $cancelledSlotAt): ?BookingWaitlist
    {
        $shiftedNotifications = [];

        $freedSlotAt = DB::transaction(function () use ($provider, $cancelledSlotAt, &$shiftedNotifications) {
            $providerClass = $provider::class;
            $lockedProvider = $providerClass::where('id', $provider->id)->lockForUpdate()->first();
            if (! $lockedProvider) {
                return $cancelledSlotAt;
            }

            $laterBookings = Booking::query()
                ->with('customer')
                ->where('bookable_type', $providerClass)
                ->where('bookable_id', $lockedProvider->id)
                ->whereDate('appointment_at', $cancelledSlotAt->toDateString())
                ->where('appointment_at', '>', $cancelledSlotAt)
                ->whereNotIn('status', [Booking::STATUS_CANCELLED, Booking::STATUS_COMPLETED])
                ->orderBy('appointment_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $targetSlot = $cancelledSlotAt->copy();

            foreach ($laterBookings as $later) {
                $previousSlot = $later->appointment_at->copy();
                $later->update(['appointment_at' => $targetSlot]);
                $shiftedNotifications[] = [
                    'booking' => $later->fresh(),
                    'customer' => $later->customer,
                    'old_time' => $previousSlot->format('Y-m-d H:i'),
                    'new_time' => $targetSlot->format('Y-m-d H:i'),
                ];
                $targetSlot = $previousSlot;
            }

            return $targetSlot;
        });

        foreach ($shiftedNotifications as $item) {
            if ($item['customer']) {
                try {
                    PlatformNotifier::notifyUser(
                        $item['customer'],
                        'booking_shifted',
                        "Your appointment moved earlier to {$item['new_time']}",
                        "نوبت شما به ساعت زودتر ({$item['new_time']}) منتقل شد",
                        "An earlier slot opened up, so your appointment shifted from {$item['old_time']} to {$item['new_time']}.",
                        "با لغو یک نوبت زودتر، زمان رزرو شما از {$item['old_time']} به {$item['new_time']} تغییر یافت.",
                        route('customer.bookings.index') . '#booking-' . $item['booking']->id
                    );
                } catch (Throwable $e) {
                    Log::warning('Failed to notify shifted booking customer.', ['error' => $e->getMessage()]);
                }
            }
        }

        return self::offerNextForSlot($provider, $freedSlotAt);
    }

    public static function offerNextForSlot(Salon|MobileStylist $provider, Carbon $appointmentAt): ?BookingWaitlist
    {
        $offered = DB::transaction(function () use ($provider, $appointmentAt) {
            $providerClass = $provider::class;
            $lockedProvider = $providerClass::where('id', $provider->id)->lockForUpdate()->first();
            if (! $lockedProvider) {
                return null;
            }

            // Expire any stale offers for this provider first
            BookingWaitlist::query()
                ->where('bookable_type', $providerClass)
                ->where('bookable_id', $lockedProvider->id)
                ->where('status', BookingWaitlist::STATUS_OFFERED)
                ->where('offer_expires_at', '<=', now())
                ->update(['status' => BookingWaitlist::STATUS_EXPIRED]);

            // Only one person at a time can hold an active offer for this slot
            $alreadyOffered = BookingWaitlist::query()
                ->where('bookable_type', $providerClass)
                ->where('bookable_id', $lockedProvider->id)
                ->where('appointment_at', $appointmentAt)
                ->where('status', BookingWaitlist::STATUS_OFFERED)
                ->where('offer_expires_at', '>', now())
                ->exists();

            if ($alreadyOffered) {
                return null;
            }

            // Pick the earliest waiting candidate on this day (strict FIFO: first person who waited gets the freed end spot)
            $candidates = BookingWaitlist::query()
                ->with(['customer', 'service', 'bookable'])
                ->where('bookable_type', $providerClass)
                ->where('bookable_id', $lockedProvider->id)
                ->whereDate('appointment_at', $appointmentAt->toDateString())
                ->where('status', BookingWaitlist::STATUS_WAITING)
                ->where('appointment_at', '>', now())
                ->orderBy('created_at')
                ->orderBy('id')
                ->get();

            foreach ($candidates as $candidate) {
                $duration = (int) ($candidate->service?->duration_minutes ?? 45);
                if (SlotAvailabilityService::hasConflict($lockedProvider, $appointmentAt, $duration, $candidate->id)) {
                    continue;
                }

                $expiresAt = now()->addHours(self::offerHoldHours());
                $candidate->update([
                    'appointment_at' => $appointmentAt,
                    'status' => BookingWaitlist::STATUS_OFFERED,
                    'offered_at' => now(),
                    'offer_expires_at' => $expiresAt,
                ]);

                return $candidate->fresh(['customer', 'service', 'bookable']);
            }

            return null;
        });

        if ($offered && $offered->customer) {
            self::notifyOffered($offered);
        }

        return $offered;
    }

    public static function expireOffers(): int
    {
        $expiredEntries = BookingWaitlist::query()
            ->with(['customer', 'bookable', 'service'])
            ->where('status', BookingWaitlist::STATUS_OFFERED)
            ->where('offer_expires_at', '<=', now())
            ->orderBy('id')
            ->get();

        if ($expiredEntries->isEmpty()) {
            return 0;
        }

        $count = 0;
        foreach ($expiredEntries as $entry) {
            $updated = BookingWaitlist::query()
                ->where('id', $entry->id)
                ->where('status', BookingWaitlist::STATUS_OFFERED)
                ->update(['status' => BookingWaitlist::STATUS_EXPIRED]);

            if (! $updated) {
                continue;
            }

            $count++;

            if ($entry->customer) {
                try {
                    PlatformNotifier::notifyUser(
                        $entry->customer,
                        'waitlist_expired',
                        'Waitlist offer expired (' . $entry->appointment_at->format('Y-m-d H:i') . ')',
                        'مهلت پیشنهاد لیست انتظار به پایان رسید (' . $entry->appointment_at->format('Y-m-d H:i') . ')',
                        'The hold window ended and the slot has moved on.',
                        'مهلت تأیید به پایان رسید و نوبت به نفر بعدی واگذار شد.',
                        route('customer.bookings.index', ['tab' => 'wl'])
                    );
                } catch (Throwable $e) {
                    Log::warning('Failed to create waitlist-expired notification.', ['error' => $e->getMessage()]);
                }
            }

            if ($entry->bookable) {
                self::offerNextForSlot($entry->bookable, $entry->appointment_at);
            }
        }

        return $count;
    }

    public static function expireOffersIfAny(): void
    {
        $hasExpired = BookingWaitlist::query()
            ->where('status', BookingWaitlist::STATUS_OFFERED)
            ->where('offer_expires_at', '<=', now())
            ->exists();

        if ($hasExpired) {
            self::expireOffers();
        }
    }

    public static function confirmOffer(
        User $customer,
        BookingWaitlist $entry,
        array $depositData,
        ?string $receiptPath = null,
    ): ?Booking {
        $booking = DB::transaction(function () use ($customer, $entry, $depositData, $receiptPath) {
            $lockedEntry = BookingWaitlist::query()
                ->with(['service', 'bookable'])
                ->where('id', $entry->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedEntry || (int) $lockedEntry->customer_id !== (int) $customer->id) {
                return null;
            }

            if (! $lockedEntry->isOfferActive() || ! $lockedEntry->bookable || ! $lockedEntry->service) {
                return null;
            }

            $providerClass = $lockedEntry->bookable_type;
            $lockedProvider = $providerClass::where('id', $lockedEntry->bookable_id)->lockForUpdate()->first();
            if (! $lockedProvider) {
                return null;
            }

            $duration = (int) $lockedEntry->service->duration_minutes;
            if (SlotAvailabilityService::hasConflict($lockedProvider, $lockedEntry->appointment_at, $duration, $lockedEntry->id)) {
                return null;
            }

            $travelFee = $providerClass === MobileStylist::class ? (float) $lockedProvider->travel_fee : 0.0;
            $totalPrice = (float) $lockedEntry->service->price + $travelFee;
            $hasDeposit = filled($depositData['deposit_reference'] ?? null) || $receiptPath !== null;
            $code = 'BK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            $created = Booking::create([
                'booking_code' => $code,
                'customer_id' => $customer->id,
                'bookable_type' => $providerClass,
                'bookable_id' => $lockedProvider->id,
                'service_id' => $lockedEntry->service_id,
                'appointment_at' => $lockedEntry->appointment_at,
                'customer_address' => $lockedEntry->customer_address,
                'customer_notes' => $lockedEntry->customer_notes,
                'total_price' => $totalPrice,
                'deposit_amount' => $lockedEntry->service->deposit_amount,
                'deposit_reference' => $depositData['deposit_reference'] ?? null,
                'deposit_receipt_note' => $depositData['deposit_receipt_note'] ?? null,
                'deposit_receipt_path' => $receiptPath,
                'deposit_submitted_at' => $hasDeposit ? now() : null,
                'status' => $hasDeposit ? Booking::STATUS_AWAITING_CONFIRMATION : Booking::STATUS_PENDING_DEPOSIT,
            ]);

            $lockedEntry->update([
                'status' => BookingWaitlist::STATUS_CONVERTED,
                'converted_booking_id' => $created->id,
            ]);

            return $created;
        });

        if ($booking) {
            try {
                if ($providerUser = $booking->providerUser()) {
                    PlatformNotifier::sendBookingUpdate($booking, $providerUser, 'created');
                }
                PlatformNotifier::sendBookingUpdate($booking, $customer, 'created');
            } catch (Throwable $e) {
                Log::warning('Post-waitlist booking notification failed.', ['error' => $e->getMessage()]);
            }
        }

        return $booking;
    }

    public static function leave(User $customer, BookingWaitlist $entry): void
    {
        $wasOffered = $entry->status === BookingWaitlist::STATUS_OFFERED;
        $provider = $entry->bookable;
        $slotAt = $entry->appointment_at;

        $entry->update(['status' => BookingWaitlist::STATUS_CANCELLED]);

        if ($wasOffered && $provider) {
            self::offerNextForSlot($provider, $slotAt);
        }
    }

    private static function notifyOffered(BookingWaitlist $entry): void
    {
        $customer = $entry->customer;
        if (! $customer) {
            return;
        }

        $locale = in_array($customer->preferred_locale, ['en', 'fa'], true) ? $customer->preferred_locale : 'en';
        $claimUrl = PlatformNotifier::publicBaseUrl() . '/customer/bookings?tab=wl';
        $slotLabel = $entry->appointment_at->format('Y-m-d H:i');
        $providerName = $entry->bookable?->displayName() ?? '';

        try {
            PlatformNotifier::dispatchMail(
                $customer->email,
                new WaitlistSlotOfferedMail($entry, $claimUrl, $locale)
            );
        } catch (Throwable $e) {
            Log::warning('Failed to send waitlist offer email.', [
                'waitlist_id' => $entry->id,
                'error' => $e->getMessage(),
            ]);
        }

        try {
            PlatformNotifier::notifyUser(
                $customer,
                'waitlist_offered',
                "Slot opened at {$providerName} ({$slotLabel})",
                "نوبت در {$providerName} آزاد شد ({$slotLabel})",
                'Pay the deposit before ' . $entry->offer_expires_at?->format('H:i') . ' to confirm your slot.',
                'برای قطعی‌کردن نوبت تا ساعت ' . $entry->offer_expires_at?->format('H:i') . ' بیعانه را ثبت کنید.',
                route('customer.bookings.index', ['tab' => 'wl'])
            );
        } catch (Throwable $e) {
            Log::warning('Failed to create waitlist offer in-app notification.', [
                'waitlist_id' => $entry->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
