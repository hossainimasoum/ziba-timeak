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
}
