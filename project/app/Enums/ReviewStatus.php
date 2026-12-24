<?php

namespace App\Enums;

enum ReviewStatus: string
{
    case New = 'new';
    case Reviewing = 'reviewing';
    case Shortlisted = 'shortlisted';
    case Rejected = 'rejected';

    /** Label shown in the admin panel. */
    public function label(): string
    {
        return match ($this) {
            self::New => 'New',
            self::Reviewing => 'Reviewing',
            self::Shortlisted => 'Shortlisted',
            self::Rejected => 'Rejected',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::New => 'brand',
            self::Reviewing => 'warning',
            self::Shortlisted => 'success',
            self::Rejected => 'danger',
        };
    }

    /** @return array<string, string> value => label, for select boxes */
    public static function options(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn (self $case) => $case->label(), self::cases()),
        );
    }
}
