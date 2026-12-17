<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\MobileStylist;
use App\Models\Salon;
use Illuminate\Support\Carbon;

class SlotAvailabilityService
{
    private const BLOCKING_STATUSES = [
        Booking::STATUS_PENDING_DEPOSIT,
        Booking::STATUS_AWAITING_CONFIRMATION,
        Booking::STATUS_CONFIRMED,
    ];

    /**
     * @return array<int, array{time: string, datetime: string, available: bool}>
     */
    public static function getSlotsForDate(Salon|MobileStylist $provider, string $date, int $durationMinutes = 45): array
    {
        if ($provider instanceof MobileStylist && ! $provider->is_available) {
            return [];
        }

        $day = Carbon::parse($date)->startOfDay();
        $dayKey = strtolower($day->format('D'));
        $schedule = is_array($provider->working_schedule) ? $provider->working_schedule : null;

        if ($schedule && isset($schedule[$dayKey]) && is_array($schedule[$dayKey])) {
            if (empty($schedule[$dayKey]['open'])) {
                return [];
            }
            $startTime = (string) ($schedule[$dayKey]['start'] ?? '09:00');
            $endTime = (string) ($schedule[$dayKey]['end'] ?? '21:00');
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

        $slots = [];
        $cursor = $windowStart->copy();
        $now = now();

        while ($cursor->copy()->addMinutes($durationMinutes)->lte($windowEnd)) {
            $slotEnd = $cursor->copy()->addMinutes($durationMinutes);
            $isAvailable = $cursor->gt($now)
                && ! self::overlapsExisting($cursor, $slotEnd, $existingBookings)
                && ! self::overlapsTimeBlocks($cursor, $slotEnd, $timeBlocks);

            $slots[] = [
                'time' => $cursor->format('H:i'),
                'datetime' => $cursor->format('Y-m-d\TH:i'),
                'available' => $isAvailable,
            ];

            $cursor->addMinutes(30);
        }

        return $slots;
    }

    public static function hasConflict(Salon|MobileStylist $provider, Carbon $startAt, int $durationMinutes): bool
    {
        $endAt = $startAt->copy()->addMinutes($durationMinutes);

        $dayKey = strtolower($startAt->format('D'));
        $schedule = is_array($provider->working_schedule) ? $provider->working_schedule : null;
        if ($schedule && isset($schedule[$dayKey]) && is_array($schedule[$dayKey])) {
            if (empty($schedule[$dayKey]['open'])) {
                return true;
            }
            $dayOpen = $startAt->copy()->startOfDay()->setTimeFromTimeString((string) ($schedule[$dayKey]['start'] ?? '09:00'));
            $dayClose = $startAt->copy()->startOfDay()->setTimeFromTimeString((string) ($schedule[$dayKey]['end'] ?? '21:00'));
            if ($startAt->lt($dayOpen) || $endAt->gt($dayClose)) {
                return true;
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

        $timeBlocks = $provider->timeBlocks()
            ->where('starts_at', '<', $endAt)
            ->where('ends_at', '>', $startAt)
            ->get();

        return self::overlapsTimeBlocks($startAt, $endAt, $timeBlocks);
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
