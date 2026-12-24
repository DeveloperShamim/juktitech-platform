<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Models\Concerns\ClearsSiteContentCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    use ClearsSiteContentCache, HasTranslations, SoftDeletes;

    protected $guarded = ['id'];

    /** Fields stored in Bangla and English. */
    public array $translatable = ['name', 'short_description', 'description', 'tech_info', 'tags', 'meta_title', 'meta_description'];

    protected function casts(): array
    {
        return [
            'status' => ProductStatus::class,
            'is_featured' => 'boolean',
            'is_sample' => 'boolean',
            'starting_price' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function features(): HasMany
    {
        return $this->hasMany(ProductFeature::class)->orderBy('sort_order');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(PricingPackage::class)->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ProductStatus::Published);
    }
}
