<?php

namespace App\Enums;

enum OrderPaymentStatus: string
{
    case Unpaid = 'unpaid';
    case Partial = 'partial';
    case Paid = 'paid';
    case Refunded = 'refunded';

    /** Label shown in the admin panel. */
    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Unpaid',
            self::Partial => 'Partial',
            self::Paid => 'Paid',
            self::Refunded => 'Refunded',
        };
    }

    /** Badge tone for UI display. */
    public function tone(): string
    {
        return match ($this) {
            self::Unpaid => 'neutral',
            self::Partial => 'warning',
            self::Paid => 'success',
            self::Refunded => 'danger',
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
