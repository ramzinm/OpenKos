<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class RegionAndCitySeeder extends Seeder
{
    public function run(): void
    {
        $provinces = json_decode(
            File::get(database_path('data/provinces.json')),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );

        $regencies = json_decode(
            File::get(database_path('data/regencies.json')),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );

        $regenciesByProvinceId = [];

        foreach ($regencies as $regency) {
            $regenciesByProvinceId[$regency['province_id']][] = $regency;
        }

        foreach ($provinces as $province) {
            $region = Region::firstOrCreate([
                'country_code' => 'ID',
                'name' => $province['province'],
            ]);

            $cities = $regenciesByProvinceId[$province['id']] ?? [];

            foreach ($cities as $city) {
                City::firstOrCreate([
                    'region_id' => $region->id,
                    'name' => trim(($city['type'] ?? '').' '.$city['regency']),
                ]);
            }
        }

        // Saudi Arabia: administrative regions and major cities.
        $saudiRegions = [
            'Riyadh' => [
                'Riyadh', 'Al Kharj', 'Diriyah', 'Al Majmaah',
                'Al Dawadmi', 'Wadi ad-Dawasir',
            ],
            'Makkah' => [
                'Makkah', 'Jeddah', 'Taif', 'Rabigh',
                'Al Qunfudhah', 'Al Lith',
            ],
            'Madinah' => [
                'Madinah', 'Yanbu', 'AlUla', 'Badr',
            ],
            'Eastern Province' => [
                'Dammam', 'Al Khobar', 'Dhahran', 'Jubail',
                'Qatif', 'Ras Tanura', 'Al Hofuf',
                'Al Mubarraz', 'Hafar Al-Batin',
            ],
            'Al-Qassim' => [
                'Buraidah', 'Unaizah', 'Ar Rass',
            ],
            'Ha’il' => [
                'Ha’il', 'Baqa',
            ],
            'Tabuk' => [
                'Tabuk', 'Duba', 'Al Wajh', 'Umluj',
            ],
            'Northern Borders' => [
                'Arar', 'Rafha', 'Turaif',
            ],
            'Jazan' => [
                'Jazan', 'Sabya', 'Abu Arish', 'Samtah',
            ],
            'Najran' => [
                'Najran', 'Sharurah',
            ],
            'Al-Bahah' => [
                'Al Bahah', 'Baljurashi',
            ],
            'Al-Jawf' => [
                'Sakaka', 'Dumat al-Jandal', 'Qurayyat',
            ],
            'Asir' => [
                'Abha', 'Khamis Mushait', 'Bisha', 'Muhayil',
            ],
        ];

        foreach ($saudiRegions as $regionName => $cities) {
            $region = Region::firstOrCreate([
                'country_code' => 'SA',
                'name' => $regionName,
            ]);

            foreach ($cities as $cityName) {
                City::firstOrCreate([
                    'region_id' => $region->id,
                    'name' => $cityName,
                ]);
            }
        }
    }
}
