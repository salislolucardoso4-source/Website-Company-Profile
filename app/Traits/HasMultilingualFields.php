<?php

namespace App\Traits;

use Illuminate\Support\Facades\App;

trait HasMultilingualFields
{
    /**
     * Get translated attribute value with fallback to English.
     * Supported locales: en, tet, pt, id
     */
    public function trans(string $field, ?string $locale = null): mixed
    {
        $currentLocale = $locale ?: App::getLocale();
        $fallbackLocale = 'en';

        $localizedColumn = "{$field}_{$currentLocale}";
        $fallbackColumn = "{$field}_{$fallbackLocale}";

        if (!empty($this->{$localizedColumn})) {
            return $this->{$localizedColumn};
        }

        if (!empty($this->{$fallbackColumn})) {
            return $this->{$fallbackColumn};
        }

        // Return base attribute if exists
        return $this->{$field} ?? null;
    }
}
