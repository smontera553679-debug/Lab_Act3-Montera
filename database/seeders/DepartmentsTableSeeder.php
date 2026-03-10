<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentsTableSeeder extends Seeder
{
    public function run()
    {
        $departments = [
            ['name' => 'IT', 'location_id' => 1],
            ['name' => 'HR', 'location_id' => 1],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}