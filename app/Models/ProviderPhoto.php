<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ProviderPhoto extends Model
{
    use HasFactory, HasLocalizedAttributes;

    protected $fillable = [
        'photoable_type',
        'photoable_id',
        'path',
        'caption_en',
        'caption_fa',
        'description',
        'sort_order',
    ];

    public function photoable(): MorphTo
    {
        return $this->morphTo();
    }

    public function displayCaption(): ?string
    {
        return $this->localized('caption');
    }

    public function displayDescription(): ?string
    {
        return filled($this->description) ? (string) $this->description : null;
    }
}
