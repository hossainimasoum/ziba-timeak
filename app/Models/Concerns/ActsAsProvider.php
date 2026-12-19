<?php

namespace App\Models\Concerns;

use App\Models\Booking;
use App\Models\BookingWaitlist;
use App\Models\ProviderPhoto;
use App\Models\ProviderTimeBlock;
use App\Models\Report;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait ActsAsProvider
{
    public function timeBlocks(): MorphMany
    {
        return $this->morphMany(ProviderTimeBlock::class, 'blockable')->orderBy('starts_at');
    }

    public function photos(): MorphMany
    {
        return $this->morphMany(ProviderPhoto::class, 'photoable')->orderBy('sort_order')->orderBy('id');
    }
    public function services(): MorphMany
    {
        return $this->morphMany(Service::class, 'serviceable');
    }

    public function activeServices(): MorphMany
    {
        return $this->services()->where('is_active', true);
    }

    public function bookings(): MorphMany
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function waitlistEntries(): MorphMany
    {
        return $this->morphMany(BookingWaitlist::class, 'bookable');
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function visibleReviews(): MorphMany
    {
        return $this->reviews()->where('is_visible', true);
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function averageRating(): float
    {
        $avg = $this->visibleReviews()->avg('rating');

        return $avg ? round((float) $avg, 1) : 0.0;
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * @return array<string, array{enabled: bool, start: string, end: string}>
     */
    public function resolvedWorkingSchedule(): array
    {
        $defaultStart = '09:00';
        $defaultEnd = '21:00';
        if (! empty($this->opening_hours) && preg_match('/(\d{1,2}:\d{2})\s*[-–]\s*(\d{1,2}:\d{2})/', (string) $this->opening_hours, $m)) {
            $defaultStart = str_pad($m[1], 5, '0', STR_PAD_LEFT);
            $defaultEnd = str_pad($m[2], 5, '0', STR_PAD_LEFT);
        }

        $saved = is_array($this->working_schedule) ? $this->working_schedule : [];
        $days = ['sat', 'sun', 'mon', 'tue', 'wed', 'thu', 'fri'];
        $result = [];

        foreach ($days as $d) {
            $row = is_array($saved[$d] ?? null) ? $saved[$d] : [];
            $result[$d] = [
                'enabled' => array_key_exists('enabled', $row) ? (bool) $row['enabled'] : true,
                'start' => ! empty($row['start']) ? (string) $row['start'] : $defaultStart,
                'end' => ! empty($row['end']) ? (string) $row['end'] : $defaultEnd,
            ];
        }

        return $result;
    }
}
