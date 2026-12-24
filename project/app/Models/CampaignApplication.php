<?php

namespace App\Models;

use App\Enums\ReviewStatus;
use App\Enums\SelectionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CampaignApplication extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'review_status' => ReviewStatus::class,
            'selection_status' => SelectionStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (CampaignApplication $application) {
            if (empty($application->reference)) {
                $application->reference = self::newReference();
            }
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** A short, unique reference shown to the applicant, for example FW-261124-K7Q2M. */
    public static function newReference(): string
    {
        do {
            $reference = 'FW-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (self::withTrashed()->where('reference', $reference)->exists());

        return $reference;
    }
}
