<?php
namespace App\Enums;

enum UserType: string
{
    case SuperAdmin = 'super_admin';
    case CompanyAdmin = 'company_admin';
    case BranchManager = 'branch_manager';
    case CounterOperator = 'counter_operator';
    case Driver = 'driver';
    case Supervisor = 'supervisor';
    case Agent = 'agent';
    case Customer = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::CompanyAdmin => 'Company Admin',
            self::BranchManager => 'Branch Manager',
            self::CounterOperator => 'Counter Operator',
            self::Driver => 'Driver',
            self::Supervisor => 'Supervisor',
            self::Agent => 'Agent',
            self::Customer => 'Customer',
        };
    }
}
