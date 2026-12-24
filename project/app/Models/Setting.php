<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteContentCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Site settings edited from Admin > Settings (contact details, social links,
 * campaign terms, payment numbers). Text settings can hold {"bn": ..., "en": ...}.
 * Secrets such as passwords or API keys never go here; they stay in .env.
 */
class Setting extends Model
{
    use ClearsSiteContentCache;

    public const CACHE_KEY = 'site-settings';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'value' => 'array',
            'is_translatable' => 'boolean',
        ];
    }

    /** Read a setting in the current language, falling back to $default. */
    public static function get(string $key, mixed $default = null): mixed
    {
        $all = Cache::rememberForever(self::CACHE_KEY, fn () => self::query()->get(['key', 'value', 'is_translatable'])
            ->mapWithKeys(fn (self $s) => [$s->key => ['value' => $s->value, 'translatable' => $s->is_translatable]])
            ->all());

        if (! array_key_exists($key, $all)) {
            return $default;
        }

        $value = $all[$key]['value'];

        if ($all[$key]['translatable'] && is_array($value)) {
            return $value[app()->getLocale()] ?? $value[config('site.default_locale')] ?? $default;
        }

        return $value ?? $default;
    }
}
