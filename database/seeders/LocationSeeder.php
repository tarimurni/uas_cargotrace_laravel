<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Specializing strictly in major international and regional seaports.
     */
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Pelabuhan Tanjung Priok (Port of Tanjung Priok)',
                'code' => 'IDTPP',
                'type' => 'seaport',
                'city' => 'Jakarta Utara',
                'country' => 'Indonesia',
                'latitude' => -6.1017400,
                'longitude' => 106.8837700,
            ],
            [
                'name' => 'Pelabuhan Tanjung Perak (Port of Tanjung Perak)',
                'code' => 'IDSUB',
                'type' => 'seaport',
                'city' => 'Surabaya',
                'country' => 'Indonesia',
                'latitude' => -7.1994000,
                'longitude' => 112.7336000,
            ],
            [
                'name' => 'Pelabuhan Belawan (Port of Belawan)',
                'code' => 'IDBLW',
                'type' => 'seaport',
                'city' => 'Medan',
                'country' => 'Indonesia',
                'latitude' => 3.7828000,
                'longitude' => 98.6942000,
            ],
            [
                'name' => 'Port of Singapore (PSA Pasir Panjang)',
                'code' => 'SGSIN',
                'type' => 'seaport',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.2644000,
                'longitude' => 103.8400000,
            ],
            [
                'name' => 'Port of Tanjung Pelepas',
                'code' => 'MYTPP',
                'type' => 'seaport',
                'city' => 'Johor Bahru',
                'country' => 'Malaysia',
                'latitude' => 1.3653000,
                'longitude' => 103.5506000,
            ],
            [
                'name' => 'Port of Rotterdam (Maasvlakte Terminal)',
                'code' => 'NLRTM',
                'type' => 'seaport',
                'city' => 'Rotterdam',
                'country' => 'Netherlands',
                'latitude' => 51.9566000,
                'longitude' => 4.1458000,
            ],
            [
                'name' => 'Port of Shanghai (Yangshan Deep Water Port)',
                'code' => 'CNSHA',
                'type' => 'seaport',
                'city' => 'Shanghai',
                'country' => 'China',
                'latitude' => 31.2304000,
                'longitude' => 121.4737000,
            ],
            [
                'name' => 'Port of Los Angeles (Pier 400)',
                'code' => 'USLAX',
                'type' => 'seaport',
                'city' => 'Los Angeles',
                'country' => 'United States',
                'latitude' => 33.7432000,
                'longitude' => -118.2673000,
            ],
            [
                'name' => 'Port of Sydney (Port Botany Terminal)',
                'code' => 'AUSYD',
                'type' => 'seaport',
                'city' => 'Sydney',
                'country' => 'Australia',
                'latitude' => -33.9744000,
                'longitude' => 151.2153000,
            ],
            [
                'name' => 'Port of Hamburg (Waltershof Terminal)',
                'code' => 'DEHAM',
                'type' => 'seaport',
                'city' => 'Hamburg',
                'country' => 'Germany',
                'latitude' => 53.5353000,
                'longitude' => 9.9872000,
            ],
            [
                'name' => 'Port of Busan (Busan New Port)',
                'code' => 'KRPUS',
                'type' => 'seaport',
                'city' => 'Busan',
                'country' => 'South Korea',
                'latitude' => 35.1028000,
                'longitude' => 129.0403000,
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                ['code' => $location['code']],
                $location
            );
        }
    }
}
