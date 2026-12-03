<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => \Hash::make('Admin@123'),
            ],
            [
                'name' => 'SuperAdmin',
                'email' => 'superadmin@gmail.com',
                'password' => \Hash::make('superadmin@123'),
            ],
        ];

        foreach ($users as $user) {
            $admin = User::create($user);
            $admin->assignRole('admin');
        }
    }
}
