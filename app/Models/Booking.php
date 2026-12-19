<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Booking extends Model
{
    use HasFactory;

    public const STATUS_PENDING_DEPOSIT = 'pending_deposit';
    public const STATUS_AWAITING_CONFIRMATION = 'awaiting_confirmation';
    public const STATUS_DEPOSIT_REJECTED = 'deposit_rejected';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING_DEPOSIT,
        self::STATUS_AWAITING_CONFIRMATION,
        self::STATUS_DEPOSIT_REJECTED,
        self::STATUS_CONFIRMED,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
    ];

    public static function pendingDepositReviewFor(int|User $customer): ?self
    {
        $customerId = $customer instanceof User ? $customer->id : $customer;

        return self::query()
            ->where('customer_id', $customerId)
            ->where('status', self::STATUS_AWAITING_CONFIRMATION)
            ->latest('id')
            ->first();
    }

    protected $fillable = [
        'booking_code',
        'customer_id',
        'bookable_type',
        'bookable_id',
        'service_id',
        'appointment_at',
        'customer_address',
        'customer_notes',
        'total_price',
        'deposit_amount',
        'deposit_reference',
        'deposit_receipt_note',
        'deposit_receipt_path',
        'deposit_submitted_at',
        'status',
        'provider_note',
        'cancelled_by',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'appointment_at' => 'datetime',
            'deposit_submitted_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'total_price' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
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

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(BookingMessage::class)->orderBy('id');
    }

    public function unreadMessagesCountFor(int $userId): int
    {
        return $this->messages()
            ->where('sender_id', '!=', $userId)
            ->whereNull('read_at')
            ->count();
    }

    public function providerUser(): ?User
    {
        $bookable = $this->bookable;
        if (! $bookable) {
            return null;
        }

        return $this->isMobileBooking() ? $bookable->user : $bookable->owner;
    }

    public function providerPhone(): ?string
    {
        return $this->bookable?->phone ?? $this->providerUser()?->phone;
    }

    public function isMobileBooking(): bool
    {
        return $this->bookable_type === MobileStylist::class;
    }

    public function canBeCancelledByCustomer(): bool
    {
        return in_array($this->status, [
            self::STATUS_PENDING_DEPOSIT,
            self::STATUS_AWAITING_CONFIRMATION,
            self::STATUS_DEPOSIT_REJECTED,
            self::STATUS_CONFIRMED,
        ], true);
    }

    public function canBeReviewed(): bool
    {
        return $this->status === self::STATUS_COMPLETED && ! $this->review()->exists();
    }
}
