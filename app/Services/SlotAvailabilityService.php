<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingWaitlist;
use App\Models\MobileStylist;
use App\Models\Salon;
use Illuminate\Support\Carbon;

class SlotAvailabilityService
{
    private const BLOCKING_STATUSES = [
        Booking::STATUS_PENDING_DEPOSIT,
        Booking::STATUS_AWAITING_CONFIRMATION,
        Booking::STATUS_DEPOSIT_REJECTED,
        Booking::STATUS_CONFIRMED,
    ];

    /**
     * @return array<int, array{time: string, datetime: string, available: bool, booked: bool}>
     */
    public static function getSlotsForDate(Salon|MobileStylist $provider, string $date, int $durationMinutes = 45): array
    {
        WaitlistService::expireOffersIfAny();

        if ($provider instanceof MobileStylist && ! $provider->is_available) {
            return [];
        }

        $day = Carbon::parse($date)->startOfDay();
        if ($provider instanceof Salon && $provider->hasReachedDailyLimitOn($day)) {
            return [];
        }
        $dayKey = strtolower(substr($day->format('D'), 0, 3));
        $schedule = $provider->resolvedWorkingSchedule();
        $daySchedule = $schedule[$dayKey] ?? null;

        if (is_array($daySchedule) && ! ($daySchedule['enabled'] ?? true)) {
            return [];
        }

        if (is_array($daySchedule)) {
            $startTime = $daySchedule['start'];
            $endTime = $daySchedule['end'];
        } else {
            [$startTime, $endTime] = self::parseHours($provider instanceof Salon ? $provider->opening_hours : null);
        }

        $windowStart = $day->copy()->setTimeFromTimeString($startTime);
        $windowEnd = $day->copy()->setTimeFromTimeString($endTime);
        if ($windowEnd->lte($windowStart)) {
            $windowEnd = $day->copy()->setTime(21, 0);
        }

        $existingBookings = $provider->bookings()
            ->with('service')
            ->whereIn('status', self::BLOCKING_STATUSES)
            ->whereDate('appointment_at', $day->toDateString())
            ->get();

        $timeBlocks = $provider->timeBlocks()
            ->where('starts_at', '<', $day->copy()->endOfDay())
            ->where('ends_at', '>', $day)
            ->get();

        $activeOffers = $provider->waitlistEntries()
            ->with('service')
            ->where('status', BookingWaitlist::STATUS_OFFERED)
            ->where('offer_expires_at', '>', now())
            ->whereDate('appointment_at', $day->toDateString())
            ->get();

        $slots = [];
        $cursor = $windowStart->copy();
        $now = now();

        while ($cursor->copy()->addMinutes($durationMinutes)->lte($windowEnd)) {
            $slotEnd = $cursor->copy()->addMinutes($durationMinutes);
            $isFuture = $cursor->gt($now);
            $isBooked = self::overlapsExisting($cursor, $slotEnd, $existingBookings)
                || self::overlapsActiveOffers($cursor, $slotEnd, $activeOffers);
            $isBlocked = self::overlapsTimeBlocks($cursor, $slotEnd, $timeBlocks);
            $isAvailable = $isFuture && ! $isBooked && ! $isBlocked;

            $slots[] = [
                'time' => $cursor->format('H:i'),
                'datetime' => $cursor->format('Y-m-d\TH:i'),
                'available' => $isAvailable,
                'booked' => $isFuture && $isBooked && ! $isBlocked,
            ];

            $cursor->addMinutes(30);
        }

        return $slots;
    }

    public static function hasConflict(Salon|MobileStylist $provider, Carbon $startAt, int $durationMinutes, ?int $ignoreWaitlistId = null): bool
    {
        if ($provider instanceof Salon && $ignoreWaitlistId === null && $provider->hasReachedDailyLimitOn($startAt)) {
            return true;
        }

        $endAt = $startAt->copy()->addMinutes($durationMinutes);

        if (! empty($provider->working_schedule)) {
            $dayKey = strtolower(substr($startAt->format('D'), 0, 3));
            $dayCfg = $provider->resolvedWorkingSchedule()[$dayKey] ?? null;
            if (is_array($dayCfg)) {
                if (! ($dayCfg['enabled'] ?? true)) {
                    return true;
                }
                if ($startAt->format('H:i') < $dayCfg['start'] || $endAt->format('H:i') > $dayCfg['end']) {
                    return true;
                }
            }
        }

        $existingBookings = $provider->bookings()
            ->with('service')
            ->whereIn('status', self::BLOCKING_STATUSES)
            ->whereDate('appointment_at', $startAt->toDateString())
            ->get();

        if (self::overlapsExisting($startAt, $endAt, $existingBookings)) {
            return true;
        }

        $activeOffers = $provider->waitlistEntries()
            ->with('service')
            ->where('status', BookingWaitlist::STATUS_OFFERED)
            ->where('offer_expires_at', '>', now())
            ->whereDate('appointment_at', $startAt->toDateString())
            ->when($ignoreWaitlistId !== null, fn ($q) => $q->where('id', '!=', $ignoreWaitlistId))
            ->get();

        if (self::overlapsActiveOffers($startAt, $endAt, $activeOffers)) {
            return true;
        }

        $timeBlocks = $provider->timeBlocks()
            ->where('starts_at', '<', $endAt)
            ->where('ends_at', '>', $startAt)
            ->get();

        return self::overlapsTimeBlocks($startAt, $endAt, $timeBlocks);
    }

    private static function overlapsActiveOffers(Carbon $start, Carbon $end, $offers): bool
    {
        foreach ($offers as $offer) {
            $oStart = $offer->appointment_at->copy();
            $oDuration = (int) ($offer->service?->duration_minutes ?? 45);
            $oEnd = $oStart->copy()->addMinutes($oDuration);

            if ($start->lt($oEnd) && $end->gt($oStart)) {
                return true;
            }
        }

        return false;
    }

    private static function overlapsExisting(Carbon $start, Carbon $end, $bookings): bool
    {
        foreach ($bookings as $booking) {
            $bStart = $booking->appointment_at->copy();
            $bDuration = (int) ($booking->service?->duration_minutes ?? 45);
            $bEnd = $bStart->copy()->addMinutes($bDuration);

            if ($start->lt($bEnd) && $end->gt($bStart)) {
                return true;
            }
        }

        return false;
    }

    private static function overlapsTimeBlocks(Carbon $start, Carbon $end, $timeBlocks): bool
    {
        foreach ($timeBlocks as $block) {
            if ($start->lt($block->ends_at) && $end->gt($block->starts_at)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private static function parseHours(?string $openingHours): array
    {
        if ($openingHours && preg_match('/(\d{1,2}:\d{2})\s*[-–]\s*(\d{1,2}:\d{2})/', $openingHours, $matches)) {
            return [$matches[1], $matches[2]];
        }

        return ['09:00', '21:00'];
    }
}
