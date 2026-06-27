<?php
namespace App\Enums;

enum Frequency: string
{
    case Daily = 'daily';
    case Weekly = 'weekly';
    case OneTime = 'one_time';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::Daily => 'Daily',
            self::Weekly => 'Weekly',
            self::OneTime => 'One Time',
            self::Custom => 'Custom',
        };
    }
}
