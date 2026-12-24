<?php

namespace App\Enums;

enum OrderSource: string
{
    case Package = 'package';
    case Inquiry = 'inquiry';
    case Campaign = 'campaign';

    /** Label shown in the admin panel. */
    public function label(): string
    {
        return match ($this) {
            self::Package => 'Package',
            self::Inquiry => 'Inquiry',
            self::Campaign => 'Campaign',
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
