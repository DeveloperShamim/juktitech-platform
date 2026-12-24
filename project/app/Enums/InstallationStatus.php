<?php

namespace App\Enums;

enum InstallationStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Testing = 'testing';
    case Completed = 'completed';
    case OnHold = 'on_hold';

    /** Label shown in the admin panel. */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::InProgress => 'In progress',
            self::Testing => 'Testing',
            self::Completed => 'Completed',
            self::OnHold => 'On hold',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'muted',
            self::InProgress => 'warning',
            self::Testing => 'brand',
            self::Completed => 'success',
            self::OnHold => 'danger',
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
