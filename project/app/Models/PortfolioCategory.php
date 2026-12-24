<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteContentCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class PortfolioCategory extends Model
{
    use ClearsSiteContentCache, HasTranslations;

    protected $guarded = ['id'];

    /** Fields stored in Bangla and English. */
    public array $translatable = ['name'];

    public function items(): HasMany
    {
        return $this->hasMany(PortfolioItem::class, 'category_id');
    }
}
