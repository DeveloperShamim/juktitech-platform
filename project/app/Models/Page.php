<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteContentCache;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use ClearsSiteContentCache, HasTranslations;

    protected $guarded = ['id'];

    /** Fields stored in Bangla and English. */
    public array $translatable = ['title', 'body', 'meta_title', 'meta_description'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }
}
