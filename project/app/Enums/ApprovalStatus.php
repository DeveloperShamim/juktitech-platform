<?php

namespace App\Enums;

enum ApprovalStatus: string
{
    case Pending = 'pending';
    case Quoted = 'quoted';
    case Approved = 'approved';
    case Rejected = 'rejected';

    /** Label shown in the admin panel. */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Quoted => 'Quoted',
            self::Approved => 'Approved',
            self::Rejected => 'Rejected',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'muted',
            self::Quoted => 'brand',
            self::Approved => 'success',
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
