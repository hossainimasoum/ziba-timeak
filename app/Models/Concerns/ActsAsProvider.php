<?php

namespace App\Models\Concerns;

use App\Models\Booking;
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
}
