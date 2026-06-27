<?php
namespace App\Enums;

enum ExpenseCategory: string
{
    case Fuel = 'fuel';
    case Maintenance = 'maintenance';
    case Salary = 'salary';
    case Utility = 'utility';
    case Rent = 'rent';
    case Travel = 'travel';
    case Office = 'office';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Fuel => 'Fuel',
            self::Maintenance => 'Maintenance',
            self::Salary => 'Salary',
            self::Utility => 'Utility',
            self::Rent => 'Rent',
            self::Travel => 'Travel',
            self::Office => 'Office',
            self::Other => 'Other',
        };
    }
}
