<?php

namespace App\Models\Concerns;

/**
 * JSON columns with one value per language: {"hy": "...", "en": "...", "ru": "..."}.
 */
trait HasTranslations
{
    public const LOCALES = ['hy', 'en', 'ru'];

    public function translated(string $attribute, ?string $locale = null): string
    {
        $values = $this->{$attribute} ?? [];
        $locale = $locale ?? app()->getLocale();

        return $values[$locale] ?? $values['en'] ?? (string) reset($values);
    }
}
