<?php

namespace App\Models\Concerns;

trait HasLocalizedAttributes
{
    public function localized(string $baseField): ?string
    {
        $locale = app()->getLocale() === 'fa' ? 'fa' : 'en';
        $primary = "{$baseField}_{$locale}";
        $fallback = $locale === 'fa' ? "{$baseField}_en" : "{$baseField}_fa";

        $value = $this->getAttribute($primary);

        return filled($value) ? $value : $this->getAttribute($fallback);
    }
}
