<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            [
                'rajaongkir_city_id' => '23',
                'province' => 'Jawa Barat',
                'city' => 'Bandung',
                'district' => 'Coblong',
                'postal_code' => '40132',
                'label' => 'Bandung, Jawa Barat - Coblong (40132)',
            ],
            [
                'rajaongkir_city_id' => '23',
                'province' => 'Jawa Barat',
                'city' => 'Bandung',
                'district' => 'Dago',
                'postal_code' => '40135',
                'label' => 'Bandung, Jawa Barat - Dago (40135)',
            ],
            [
                'rajaongkir_city_id' => '23',
                'province' => 'Jawa Barat',
                'city' => 'Bandung',
                'district' => 'Cidadap',
                'postal_code' => '40142',
                'label' => 'Bandung, Jawa Barat - Cidadap (40142)',
            ],
            [
                'rajaongkir_city_id' => '22',
                'province' => 'Jawa Barat',
                'city' => 'Bandung Barat',
                'district' => 'Lembang',
                'postal_code' => '40391',
                'label' => 'Bandung Barat, Jawa Barat - Lembang (40391)',
            ],
            [
                'rajaongkir_city_id' => '97',
                'province' => 'Jawa Barat',
                'city' => 'Cimahi',
                'district' => 'Cimahi Tengah',
                'postal_code' => '40522',
                'label' => 'Cimahi, Jawa Barat - Cimahi Tengah (40522)',
            ],
            [
                'rajaongkir_city_id' => '419',
                'province' => 'Jawa Barat',
                'city' => 'Sumedang',
                'district' => 'Jatinangor',
                'postal_code' => '45363',
                'label' => 'Sumedang, Jawa Barat - Jatinangor (45363)',
            ],
            [
                'rajaongkir_city_id' => '114',
                'province' => 'Jawa Barat',
                'city' => 'Garut',
                'district' => 'Tarogong Kaler',
                'postal_code' => '44151',
                'label' => 'Garut, Jawa Barat - Tarogong Kaler (44151)',
            ],
            [
                'rajaongkir_city_id' => '78',
                'province' => 'Jawa Barat',
                'city' => 'Bogor',
                'district' => 'Bogor Tengah',
                'postal_code' => '16121',
                'label' => 'Bogor, Jawa Barat - Bogor Tengah (16121)',
            ],
            [
                'rajaongkir_city_id' => '151',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'district' => 'Kebayoran Baru',
                'postal_code' => '12110',
                'label' => 'Jakarta Selatan, DKI Jakarta - Kebayoran Baru (12110)',
            ],
            [
                'rajaongkir_city_id' => '153',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Pusat',
                'district' => 'Menteng',
                'postal_code' => '10310',
                'label' => 'Jakarta Pusat, DKI Jakarta - Menteng (10310)',
            ],
        ];

        foreach ($regions as $region) {
            Region::firstOrCreate(
                ['label' => $region['label']],
                $region
            );
        }
    }
}
