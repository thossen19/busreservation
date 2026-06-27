<?php
namespace App\Enums;

enum CityTermType: string
{
    case Pickup = 'pickup';
    case Drop = 'drop';
    case Both = 'both';

    public function label(): string
    {
        return match ($this) {
            self::Pickup => 'Pickup Point',
            self::Drop => 'Drop Point',
            self::Both => 'Pickup & Drop',
        };
    }
}
