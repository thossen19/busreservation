<?php
namespace App\Enums;

enum IdType: string
{
    case Nid = 'nid';
    case Passport = 'passport';
    case DrivingLicense = 'driving_license';

    public function label(): string
    {
        return match ($this) {
            self::Nid => 'National ID',
            self::Passport => 'Passport',
            self::DrivingLicense => 'Driving License',
        };
    }
}
