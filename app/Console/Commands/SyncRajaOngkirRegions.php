<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RajaOngkirService;
use App\Models\Region;

class SyncRajaOngkirRegions extends Command
{
    protected $signature = 'rajaongkir:sync-regions';
    protected $description = 'Menyinkronkan data Kota/Kabupaten dari API RajaOngkir ke tabel regions lokal';

    public function handle(RajaOngkirService $rajaOngkirService)
    {
        $this->info('Mengambil data kota/kabupaten dari API RajaOngkir...');

        $cities = $rajaOngkirService->getCities();

        if (empty($cities)) {
            $this->warn('Tidak ada data kota yang dikembalikan dari API RajaOngkir (atau API Key belum dikonfigurasi). Menggunakan fallback seeder atau data lokal jika ada.');
            
            // Jika kosong (misalnya karena starter key atau mode offline), kita jalankan RegionSeeder agar tetap terisi
            $this->call('db:seed', ['--class' => 'RegionSeeder']);
            $this->info('RegionSeeder berhasil dijalankan sebagai fallback.');
            return 0;
        }

        $bar = $this->output->createProgressBar(count($cities));
        $bar->start();

        $syncedCount = 0;

        foreach ($cities as $city) {
            $cityId = $city['city_id'] ?? null;
            if (!$cityId) {
                $bar->advance();
                continue;
            }

            $province = $city['province'] ?? 'Jawa Barat';
            $type = $city['type'] ?? '';
            $cityName = $city['city_name'] ?? '';
            $fullCity = trim($type . ' ' . $cityName);
            $postalCode = $city['postal_code'] ?? null;

            $label = trim($fullCity . ', ' . $province . ($postalCode ? ' (' . $postalCode . ')' : ''));

            Region::updateOrCreate(
                ['rajaongkir_city_id' => (string) $cityId],
                [
                    'province' => $province,
                    'city' => $fullCity,
                    'postal_code' => $postalCode,
                    'label' => $label,
                ]
            );

            $syncedCount++;
            $bar->advance();
        }

        $bar->finish();
        $this->line('');
        $this->info("Sinkronisasi selesai! Berhasil menyinkronkan {$syncedCount} kota/kabupaten ke tabel regions.");

        return 0;
    }
}
