<?php
namespace App\Enums;

enum ReviewRating: int
{
    case One = 1;
    case Two = 2;
    case Three = 3;
    case Four = 4;
    case Five = 5;

    public function label(): string
    {
        return match ($this) {
            self::One => '1 Star',
            self::Two => '2 Stars',
            self::Three => '3 Stars',
            self::Four => '4 Stars',
            self::Five => '5 Stars',
        };
    }
}
