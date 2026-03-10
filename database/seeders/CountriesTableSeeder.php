<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;

class CountriesTableSeeder extends Seeder
{
    public function run()
    {
        $countries = [
            ['name' => 'Philippines'],
            ['name' => 'USA'],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
}