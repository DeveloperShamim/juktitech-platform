<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteContentCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class PackageItem extends Model
{
    use ClearsSiteContentCache, HasTranslations;

    protected $guarded = ['id'];

    /** Fields stored in Bangla and English. */
    public array $translatable = ['label'];

    protected function casts(): array
    {
        return [
            'is_included' => 'boolean',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(PricingPackage::class);
    }
}
