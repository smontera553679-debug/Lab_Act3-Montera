<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call other seeders
        $this->call([
            CountriesTableSeeder::class,
            LocationsTableSeeder::class,
            DepartmentsTableSeeder::class,
            EmployeesTableSeeder::class,
        ]);

        // Optional: keep your test user
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}