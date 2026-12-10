<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'PAPEG')->firstOrFail();

        $cities = [
            ['code' => '95.01', 'name' => 'Kabupaten Jayawijaya'],
            ['code' => '95.02', 'name' => 'Kabupaten Pegunungan Bintang'],
            ['code' => '95.03', 'name' => 'Kabupaten Yahukimo'],
            ['code' => '95.04', 'name' => 'Kabupaten Tolikara'],
        ];

        foreach ($cities as $city) {
            City::create($city + ['province_id' => $province->id]);
        }
    }
}