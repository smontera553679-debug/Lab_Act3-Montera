<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationsTableSeeder extends Seeder
{
    public function run()
    {
        $locations = [
            ['name' => 'Quezon City', 'country_id' => 1],
            ['name' => 'New York', 'country_id' => 2],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}