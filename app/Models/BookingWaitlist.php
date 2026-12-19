<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class BookingWaitlist extends Model
{
    use HasFactory;

    protected $table = 'booking_waitlist';

    public const STATUS_WAITING = 'waiting';
    public const STATUS_OFFERED = 'offered';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_CONVERTED = 'converted';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_WAITING,
        self::STATUS_OFFERED,
        self::STATUS_EXPIRED,
        self::STATUS_CONVERTED,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'customer_id',
        'bookable_type',
        'bookable_id',
        'service_id',
        'appointment_at',
        'customer_address',
        'customer_notes',
        'status',
        'offered_at',
        'offer_expires_at',
        'converted_booking_id',
    ];

    protected function casts(): array
    {
        return [
            'appointment_at' => 'datetime',
            'offered_at' => 'datetime',
            'offer_expires_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function bookable(): MorphTo
    {
        return $this->morphTo();
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function convertedBooking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'converted_booking_id');
    }

    public function isOfferActive(): bool
    {
        return $this->status === self::STATUS_OFFERED
            && $this->offer_expires_at !== null
            && $this->offer_expires_at->isFuture();
    }

    public function queuePosition(): int
    {
        return self::query()
            ->where('bookable_type', $this->bookable_type)
            ->where('bookable_id', $this->bookable_id)
            ->where('appointment_at', $this->appointment_at)
            ->whereIn('status', [self::STATUS_OFFERED, self::STATUS_WAITING])
            ->where('id', '<=', $this->id)
            ->count();
    }
}
