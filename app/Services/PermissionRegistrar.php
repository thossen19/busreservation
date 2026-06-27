<?php
namespace App\Services;

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionRegistrar
{
    public function registerPermissions(): void
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $permissionGroups = [
            'Company Management' => [
                'view-companies', 'create-companies', 'edit-companies', 'delete-companies',
            ],
            'Branch Management' => [
                'view-branches', 'create-branches', 'edit-branches', 'delete-branches',
            ],
            'Route Management' => [
                'view-routes', 'create-routes', 'edit-routes', 'delete-routes',
            ],
            'Bus Management' => [
                'view-buses', 'create-buses', 'edit-buses', 'delete-buses',
            ],
            'Trip Management' => [
                'view-trips', 'create-trips', 'edit-trips', 'delete-trips',
            ],
            'Booking Management' => [
                'view-bookings', 'create-bookings', 'edit-bookings', 'delete-bookings', 'cancel-bookings',
            ],
            'Ticket Management' => [
                'view-tickets', 'create-tickets', 'edit-tickets', 'delete-tickets',
            ],
            'Payment Management' => [
                'view-payments', 'process-payments', 'refund-payments',
            ],
            'User Management' => [
                'view-users', 'create-users', 'edit-users', 'delete-users',
            ],
            'Agent Management' => [
                'view-agents', 'create-agents', 'edit-agents', 'delete-agents', 'approve-agents',
            ],
            'Driver Management' => [
                'view-drivers', 'create-drivers', 'edit-drivers', 'delete-drivers',
            ],
            'Report Management' => [
                'view-reports', 'export-reports',
            ],
            'Settings' => [
                'view-settings', 'edit-settings',
            ],
        ];

        foreach ($permissionGroups as $group => $permissions) {
            foreach ($permissions as $permission) {
                Permission::firstOrCreate([
                    'name' => $permission,
                    'guard_name' => 'web',
                    'group' => $group,
                ]);
            }
        }

        $this->registerRoles();
    }

    private function registerRoles(): void
    {
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        $companyAdmin = Role::firstOrCreate(['name' => 'Company Admin', 'guard_name' => 'web']);
        $companyAdmin->syncPermissions(Permission::all());

        $branchManager = Role::firstOrCreate(['name' => 'Branch Manager', 'guard_name' => 'web']);
        $branchManager->syncPermissions([
            'view-routes', 'view-buses', 'view-trips', 'view-bookings',
            'create-bookings', 'edit-bookings', 'cancel-bookings',
            'view-tickets', 'create-tickets',
            'view-payments', 'process-payments',
            'view-drivers', 'view-users',
            'view-reports',
        ]);

        $counterOperator = Role::firstOrCreate(['name' => 'Counter Operator', 'guard_name' => 'web']);
        $counterOperator->syncPermissions([
            'view-trips', 'view-bookings', 'create-bookings', 'cancel-bookings',
            'view-tickets', 'create-tickets', 'view-payments', 'process-payments',
        ]);

        $supervisor = Role::firstOrCreate(['name' => 'Supervisor', 'guard_name' => 'web']);
        $supervisor->syncPermissions([
            'view-routes', 'view-buses', 'view-trips', 'view-bookings',
            'create-bookings', 'edit-bookings', 'cancel-bookings',
            'view-tickets', 'create-tickets',
            'view-payments', 'process-payments',
            'view-drivers', 'view-agents', 'view-users',
            'view-reports',
        ]);

        $agent = Role::firstOrCreate(['name' => 'Agent', 'guard_name' => 'web']);
        $agent->syncPermissions([
            'view-trips', 'view-bookings', 'create-bookings',
            'view-tickets', 'view-payments',
        ]);

        $driver = Role::firstOrCreate(['name' => 'Driver', 'guard_name' => 'web']);
        $driver->syncPermissions([
            'view-trips', 'view-bookings', 'view-tickets',
        ]);

        $customer = Role::firstOrCreate(['name' => 'Customer', 'guard_name' => 'web']);
        $customer->syncPermissions([
            'view-trips', 'create-bookings', 'view-bookings', 'cancel-bookings',
        ]);
    }
}
