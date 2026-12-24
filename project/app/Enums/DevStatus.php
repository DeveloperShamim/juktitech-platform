<?php

namespace App\Enums;

enum DevStatus: string
{
    case NotStarted = 'not_started';
    case InProgress = 'in_progress';
    case Testing = 'testing';
    case Done = 'done';

    /** Label shown in the admin panel. */
    public function label(): string
    {
        return match ($this) {
            self::NotStarted => 'Not started',
            self::InProgress => 'In progress',
            self::Testing => 'Testing',
            self::Done => 'Done',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::NotStarted => 'muted',
            self::InProgress => 'brand',
            self::Testing => 'warning',
            self::Done => 'success',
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
