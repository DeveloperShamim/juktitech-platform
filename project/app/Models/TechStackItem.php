<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteContentCache;
use Illuminate\Database\Eloquent\Model;

/** A tool or integration in the homepage logo strip. Brand names are the same in every language. */
class TechStackItem extends Model
{
    use ClearsSiteContentCache;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }
}
