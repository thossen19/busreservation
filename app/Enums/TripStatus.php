<?php
namespace App\Enums;

enum TripStatus: string
{
    case Scheduled = 'scheduled';
    case Departed = 'departed';
    case Arrived = 'arrived';
    case Cancelled = 'cancelled';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Scheduled => 'Scheduled',
            self::Departed => 'Departed',
            self::Arrived => 'Arrived',
            self::Cancelled => 'Cancelled',
            self::Completed => 'Completed',
        };
    }
}
