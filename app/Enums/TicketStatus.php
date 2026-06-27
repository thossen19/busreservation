<?php
namespace App\Enums;

enum TicketStatus: string
{
    case Active = 'active';
    case Used = 'used';
    case Cancelled = 'cancelled';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Used => 'Used',
            self::Cancelled => 'Cancelled',
            self::Expired => 'Expired',
        };
    }
}
