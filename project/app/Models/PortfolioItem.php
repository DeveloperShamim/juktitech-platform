<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteContentCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class PortfolioItem extends Model
{
    use ClearsSiteContentCache, HasTranslations;

    protected $guarded = ['id'];

    /** Fields stored in Bangla and English. */
    public array $translatable = ['title', 'description', 'technologies'];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'is_sample' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PortfolioCategory::class);
    }
}
