<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'SuperAdmin',
                'email' => 'superadmin@gmail.com',
                'password' => \Hash::make('superadmin@123'),
                'role' => 'super-admin',
            ],
            [
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => \Hash::make('admin@123'),
                'role' => 'admin',
            ],
        ];

        foreach ($users as $user) {
            // 1. Ensure the role exists in Spatie's roles table
            $role = Role::firstOrCreate(['name' => $user['role']]);
            unset($user['role']);

            // 2. Create the user if the email doesn't already exist
            $createdUser = User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );

            // 3. Assign the role
            $createdUser->assignRole($role);
        }
    }
}
