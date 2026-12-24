<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteContentCache;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

/**
 * A stacked project card on the homepage: one of Jukti Tech's ready-made
 * websites (type "product") or a website built for a client (type "client").
 */
class FeaturedProject extends Model
{
    use ClearsSiteContentCache, HasTranslations;

    public const TYPES = [
        'product' => 'Ready-made website · Live demo',
        'client' => 'Client website',
    ];

    protected $guarded = ['id'];

    /** Fields stored in Bangla and English. */
    public array $translatable = ['industry', 'headline', 'summary', 'stat1_label', 'stat1_value', 'stat2_label', 'stat2_value'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }
}
