<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'view.dashboard',

            // Employees
            'view.employees',
            'create.employees',
            'edit.employees',
            'delete.employees',

            // Departments
            'view.departments',
            'create.departments',
            'edit.departments',
            'delete.departments',

            // Positions
            'view.positions',
            'create.positions',
            'edit.positions',
            'delete.positions',

            // Attendance
            'view.attendance',
            'create.attendance',
            'edit.attendance',
            'delete.attendance',

            // Users
            'view.users',
            'create.users',
            'edit.users',
            'delete.users',

            // Roles
            'view.roles',
            'create.roles',
            'edit.roles',
            'delete.roles',

            'view.permissions',
            'create.permissions',
            'edit.permissions',
            'delete.permissions',

            // Reports
            'view.reports',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Create roles
        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        // Admin gets all permissions
        $admin->syncPermissions($permissions);

        Role::firstOrCreate([
            'name' => 'super-admin',
            'guard_name' => 'web',
        ]);
    }
}
