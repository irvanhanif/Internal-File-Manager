<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Finance'],
            ['name' => 'Human Resources'],
            ['name' => 'Legal'],
            ['name' => 'Marketing'],
            ['name' => 'IT Support'],
        ];

        foreach ($departments as $department) {
            Department::firstOrCreate($department);
        }
    }
}
