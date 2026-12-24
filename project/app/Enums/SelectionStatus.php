<?php

namespace App\Enums;

enum SelectionStatus: string
{
    case Pending = 'pending';
    case Selected = 'selected';
    case NotSelected = 'not_selected';

    /** Label shown in the admin panel. */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Selected => 'Selected',
            self::NotSelected => 'Not selected',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'neutral',
            self::Selected => 'success',
            self::NotSelected => 'danger',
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
