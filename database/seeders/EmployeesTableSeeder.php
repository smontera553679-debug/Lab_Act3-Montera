<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeesTableSeeder extends Seeder
{
    public function run()
    {
        $employees = [
            ['name' => 'John Doe', 'department_id' => 1],
            ['name' => 'Jane Smith', 'department_id' => 2],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}