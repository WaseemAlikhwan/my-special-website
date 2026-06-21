<?php

namespace App\Models\Concerns;

trait HasTranslations
{
    public function translate(string $attribute, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');
        $value = $this->getAttribute($attribute);

        if (! is_array($value)) {
            return (string) ($value ?? '');
        }

        return $value[$locale]
            ?? $value[$fallback]
            ?? (string) reset($value);
    }

    public function getLocalizedTitleAttribute(): string
    {
        return $this->translate('title');
    }

    public function getLocalizedDescriptionAttribute(): string
    {
        return $this->translate('description');
    }
}
