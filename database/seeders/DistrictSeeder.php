<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            '95.01' => [
                ['code' => '95.01.01', 'name' => 'Wamena'],
                ['code' => '95.01.02', 'name' => 'Kurulu'],
            ],
            '95.02' => [
                ['code' => '95.02.01', 'name' => 'Oksibil'],
                ['code' => '95.02.02', 'name' => 'Kiwirok'],
            ],
            '95.03' => [
                ['code' => '95.03.34', 'name' => 'Holuwon'],
                ['code' => '95.03.35', 'name' => 'Lolat'],
            ],
            '95.04' => [
                ['code' => '95.04.13', 'name' => 'Nelawi'],
                ['code' => '95.04.42', 'name' => 'Aweku'],
            ],
        ];

        foreach ($districts as $cityCode => $items) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($items as $item) {
                District::create($item + ['city_id' => $city->id]);
            }
        }
    }
}