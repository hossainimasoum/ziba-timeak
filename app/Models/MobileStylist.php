<?php

namespace App\Models;

use App\Models\Concerns\ActsAsProvider;
use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MobileStylist extends Model
{
    use ActsAsProvider, HasFactory, HasLocalizedAttributes;

    public const SPECIALTIES = ['mens_barber', 'womens_stylist', 'unisex'];
    public const STATUSES = ['pending', 'approved', 'rejected'];

    protected $fillable = [
        'user_id',
        'slug',
        'display_name_en',
        'display_name_fa',
        'specialty',
        'city_en',
        'city_fa',
        'coverage_areas_en',
        'coverage_areas_fa',
        'max_radius_km',
        'travel_fee',
        'phone',
        'bio_en',
        'bio_fa',
        'deposit_card_info',
        'is_available',
        'working_schedule',
        'status',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
            'working_schedule' => 'array',
            'travel_fee' => 'decimal:2',
            'max_radius_km' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function displayName(): string
    {
        return (string) $this->localized('display_name');
    }

    public function displayCity(): string
    {
        return (string) $this->localized('city');
    }

    public function displayCoverageAreas(): string
    {
        return (string) $this->localized('coverage_areas');
    }

    public function displayBio(): ?string
    {
        return $this->localized('bio');
    }

    public function displayDescription(): ?string
    {
        return $this->displayBio();
    }

    public function fallbackPhotoUrl(): string
    {
        $pool = match ($this->specialty) {
            'mens_barber' => [
                'images/real/stylist-3.jpg',
                'images/real/stylist-1.jpg',
                'images/real/salon-1.jpg',
            ],
            'womens_stylist' => [
                'images/real/stylist-4.jpg',
                'images/real/salon-5.jpg',
                'images/real/salon-2.jpg',
            ],
            default => [
                'images/real/stylist-2.jpg',
                'images/real/salon-3.jpg',
            ],
        };

        $idx = max(0, ((int) $this->id) - 1) % count($pool);

        return asset($pool[$idx]);
    }
}
