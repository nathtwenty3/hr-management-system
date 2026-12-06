<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionDepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['department_name' => 'IT'],
            ['department_name' => 'Sale'],
            ['department_name' => 'Marketing'],
        ];

        $positions = [
            ['position_name' => 'Frontend Developer'],
            ['position_name' => 'Backend Developer'],
            ['position_name' => 'Data Analyst'],
            ['position_name' => 'Sale Manager'],
            ['position_name' => 'Sales Representative'],
            ['position_name' => 'Marketing Specialist'],
            ['position_name' => 'Content Creator'],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
        foreach ($positions as $position) {
            Position::create($position);
        }
    }
}
