<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'phone',
    'role',
    'preferred_locale',
    'avatar_path',
    'is_active',
    'city',
    'password',
    'email_verified_at',
    'otp_code',
    'otp_sent_at',
    'otp_attempts',
    'otp_locked_until',
])]
#[Hidden(['password', 'remember_token', 'otp_code'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_SALON_OWNER = 'salon_owner';
    public const ROLE_MOBILE_STYLIST = 'mobile_stylist';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_PLATFORM_OWNER = 'platform_owner';

    public const ROLES = [
        self::ROLE_CUSTOMER,
        self::ROLE_SALON_OWNER,
        self::ROLE_MOBILE_STYLIST,
        self::ROLE_ADMIN,
        self::ROLE_PLATFORM_OWNER,
    ];

    protected $attributes = [
        'is_active' => true,
        'preferred_locale' => 'en',
        'role' => self::ROLE_CUSTOMER,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'otp_sent_at' => 'datetime',
            'otp_locked_until' => 'datetime',
            'otp_attempts' => 'integer',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function salon(): HasOne
    {
        return $this->hasOne(Salon::class, 'owner_id');
    }

    public function mobileStylist(): HasOne
    {
        return $this->hasOne(MobileStylist::class, 'user_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'customer_id');
    }

    public function waitlistEntries(): HasMany
    {
        return $this->hasMany(BookingWaitlist::class, 'customer_id')->latest('id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'customer_id');
    }

    public function reportsFiled(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class)->latest('id');
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isPlatformOwner(): bool
    {
        return $this->role === self::ROLE_PLATFORM_OWNER;
    }

    public function isAdminOrOwner(): bool
    {
        return in_array($this->role, [self::ROLE_PLATFORM_OWNER, self::ROLE_ADMIN], true);
    }

    public function dashboardRouteName(): string
    {
        return match ($this->role) {
            self::ROLE_SALON_OWNER => 'salon.dashboard',
            self::ROLE_MOBILE_STYLIST => 'stylist.dashboard',
            self::ROLE_ADMIN, self::ROLE_PLATFORM_OWNER => 'admin.dashboard',
            default => 'profile.edit',
        };
    }

    public function sendPasswordResetNotification($token): void
    {
        \App\Services\PlatformNotifier::sendPasswordReset($this, (string) $token);
    }
}
