<?php
namespace App\Enums;

enum SeatLayoutType: string
{
    case TwoByTwo = '2x2';
    case TwoByOne = '2x1';
    case OneByTwo = '1x2';
    case ThreeByTwo = '3x2';
    case Sleeper = 'sleeper';
    case DoubleDecker = 'double_decker';

    public function label(): string
    {
        return match ($this) {
            self::TwoByTwo => '2x2 Layout',
            self::TwoByOne => '2x1 Layout',
            self::OneByTwo => '1x2 Layout',
            self::ThreeByTwo => '3x2 Layout',
            self::Sleeper => 'Sleeper Layout',
            self::DoubleDecker => 'Double Decker',
        };
    }
}
