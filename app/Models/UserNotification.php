<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
    use HasFactory, HasLocalizedAttributes;

    protected $fillable = [
        'user_id',
        'type',
        'title_en',
        'title_fa',
        'body_en',
        'body_fa',
        'link',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function displayTitle(): string
    {
        return (string) $this->localized('title');
    }

    public function displayBody(): ?string
    {
        return $this->localized('body');
    }

    public function resolvedTargetUrl(User $user): string
    {
        $link = trim((string) ($this->link ?? ''));
        $isProfileLink = $link === ''
            || $link === '#'
            || preg_match('#^https?://[^/]+/profile/?$#i', $link)
            || preg_match('#^/profile/?$#i', $link);

        if (! $isProfileLink) {
            return $link;
        }

        if (str_starts_with((string) $this->type, 'waitlist_')) {
            return route('customer.bookings.index', ['tab' => 'wl']);
        }

        if (str_starts_with((string) $this->type, 'booking_')) {
            return $this->roleBookingsFallback($user);
        }

        if (in_array($this->type, ['provider_pending', 'staff_admin_created'], true) && $user->isAdminOrOwner()) {
            return route('admin.dashboard');
        }

        return $this->roleBookingsFallback($user);
    }

    private function roleBookingsFallback(User $user): string
    {
        return match ($user->role) {
            User::ROLE_SALON_OWNER => route('salon.dashboard'),
            User::ROLE_MOBILE_STYLIST => route('stylist.dashboard'),
            User::ROLE_ADMIN, User::ROLE_PLATFORM_OWNER => route('admin.dashboard'),
            default => route('customer.bookings.index'),
        };
    }
}
