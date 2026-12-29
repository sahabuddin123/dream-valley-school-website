<?php

namespace App\Models\Traits;

trait LocalizedTrait
{
    public function localized(string $field, $default = null)
    {
        $locale = app()->getLocale() ?: config('app.locale', 'en');
        if (!in_array($locale, ['en', 'bn'])) {
            $locale = 'en';
        }
        $localeField = $field . '_' . $locale;
        if (isset($this->{$localeField}) && $this->{$localeField} !== null && $this->{$localeField} !== '') {
            return $this->{$localeField};
        }
        return $this->{$field} ?? $default;
    }
}
