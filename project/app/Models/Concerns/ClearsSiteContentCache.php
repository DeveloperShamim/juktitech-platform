<?php

namespace App\Models\Concerns;

use App\Support\SiteContent;

/** Clears the cached public pages content whenever this model is saved or deleted. */
trait ClearsSiteContentCache
{
    public static function bootClearsSiteContentCache(): void
    {
        static::saved(fn () => SiteContent::flush());
        static::deleted(fn () => SiteContent::flush());
    }
}
