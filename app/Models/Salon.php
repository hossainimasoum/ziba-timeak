<?php

namespace App\Models;

use App\Models\Concerns\ActsAsProvider;
use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Salon extends Model
{
    use ActsAsProvider, HasFactory, HasLocalizedAttributes;

    public const CATEGORIES = ['women', 'men', 'unisex'];
    public const STATUSES = ['pending', 'approved', 'rejected'];

    public static function normalizeCategory(?string $category): string
    {
        return match (strtolower(trim((string) $category))) {
            'women', 'womens_salon' => 'women',
            'men', 'mens_barbershop' => 'men',
            default => 'unisex',
        };
    }

    protected $fillable = [
        'owner_id',
        'slug',
        'name_en',
        'name_fa',
        'category',
        'city_en',
        'city_fa',
        'address_en',
        'address_fa',
        'phone',
        'description_en',
        'description_fa',
        'opening_hours',
        'working_schedule',
        'deposit_card_info',
        'status',
        'admin_note',
        'cover_image',
    ];

    protected function casts(): array
    {
        return [
            'working_schedule' => 'array',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function displayName(): string
    {
        return (string) $this->localized('name');
    }

    public function displayCity(): string
    {
        return (string) $this->localized('city');
    }

    public function displayAddress(): string
    {
        return (string) $this->localized('address');
    }

    public function displayDescription(): ?string
    {
        return $this->localized('description');
    }

    public function fallbackPhotoUrl(): string
    {
        $cat = self::normalizeCategory($this->category);
        $pool = match ($cat) {
            'men' => [
                'images/real/salon-1.jpg',
                'images/real/stylist-3.jpg',
                'images/real/stylist-1.jpg',
                'images/real/salon-4.jpg',
            ],
            'women' => [
                'images/real/salon-5.jpg',
                'images/real/salon-2.jpg',
                'images/real/stylist-4.jpg',
            ],
            default => [
                'images/real/salon-3.jpg',
                'images/real/stylist-2.jpg',
                'images/real/salon-5.jpg',
            ],
        };

        $idx = max(0, ((int) $this->id) - 1) % count($pool);

        return asset($pool[$idx]);
    }
}
