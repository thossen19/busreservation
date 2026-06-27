<?php
namespace App\Enums;

enum SeatType: string
{
    case Regular = 'regular';
    case Vip = 'vip';
    case Female = 'female';
    case Disabled = 'disabled';

    public function label(): string
    {
        return match ($this) {
            self::Regular => 'Regular',
            self::Vip => 'VIP',
            self::Female => 'Female Reserved',
            self::Disabled => 'Disabled Reserved',
        };
    }
}
