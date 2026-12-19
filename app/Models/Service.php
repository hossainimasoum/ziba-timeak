<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Service extends Model
{
    use HasFactory, HasLocalizedAttributes;

    protected $fillable = [
        'serviceable_type',
        'serviceable_id',
        'name',
        'description',
        'name_en',
        'name_fa',
        'description_en',
        'description_fa',
        'duration_minutes',
        'price',
        'deposit_amount',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'price' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function serviceable(): MorphTo
    {
        return $this->morphTo();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function displayName(): string
    {
        $single = trim((string) ($this->name ?? ''));
        if ($single !== '') {
            return $single;
        }

        $fa = trim((string) ($this->name_fa ?? ''));
        if ($fa !== '') {
            return $fa;
        }

        return trim((string) ($this->name_en ?? ''));
    }

    public function displayDescription(): ?string
    {
        $single = trim((string) ($this->description ?? ''));
        if ($single !== '') {
            return $single;
        }

        $fa = trim((string) ($this->description_fa ?? ''));
        if ($fa !== '') {
            return $fa;
        }

        $en = trim((string) ($this->description_en ?? ''));

        return $en !== '' ? $en : null;
    }
}
