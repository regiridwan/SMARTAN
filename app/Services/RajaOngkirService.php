<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RajaOngkirService
{
    protected ?string $apiKey;
    protected ?string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.rajaongkir.key', env('RAJAONGKIR_API_KEY', '')) ?? '';
        $this->baseUrl = config('services.rajaongkir.base_url', env('RAJAONGKIR_BASE_URL', 'https://api.rajaongkir.com/starter')) ?? 'https://api.rajaongkir.com/starter';
    }

    /**
     * Hitung ongkos kirim menggunakan RajaOngkir API atau fallback lokal.
     * 
     * @param string|null $originCityId
     * @param string|null $destinationCityId
     * @param float $weightGram
     * @param string $courier
     * @return array [ 'shipping_cost' => float, 'courier' => string, 'service' => string, 'is_fallback' => bool ]
     */
    /**
     * Ambil daftar kota/kabupaten dari API RajaOngkir.
     * 
     * @return array
     */
    public function getCities(): array
    {
        if (empty($this->apiKey)) {
            Log::warning('RajaOngkir API Key is empty. Cannot fetch cities from API.');
            return [];
        }

        try {
            $response = Http::withHeaders([
                'key' => $this->apiKey,
            ])->get("{$this->baseUrl}/city");

            if ($response->successful()) {
                $data = $response->json();
                return $data['rajaongkir']['results'] ?? [];
            } else {
                Log::warning('RajaOngkir getCities API Error: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::warning('RajaOngkir getCities Exception: ' . $e->getMessage());
        }

        return [];
    }
    public function calculateCost(?string $originCityId, ?string $destinationCityId, float $weightGram, string $courier = 'jne'): array
    {
        $weightKg = ceil($weightGram / 1000);
        if ($weightKg < 1) {
            $weightKg = 1;
        }

        // Jika API Key kosong atau city ID belum lengkap, gunakan fallback lokal
        if (empty($this->apiKey) || empty($destinationCityId)) {
            // Fallback: Rp 3.000 / Kg, minimum Rp 10.000
            $cost = max(10000, $weightKg * 3000);
            return [
                'shipping_cost' => (float) $cost,
                'courier' => strtoupper($courier),
                'service' => 'REG (Local Estimation)',
                'is_fallback' => true,
            ];
        }

        try {
            $response = Http::withHeaders([
                'key' => $this->apiKey,
            ])->post("{$this->baseUrl}/cost", [
                'origin' => $originCityId ?? '23', // Default Bandung
                'destination' => $destinationCityId,
                'weight' => max(1000, $weightGram), // Minimal 1kg di RajaOngkir
                'courier' => $courier,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $results = $data['rajaongkir']['results'] ?? [];
                if (!empty($results) && !empty($results[0]['costs'])) {
                    $firstCostService = $results[0]['costs'][0];
                    $costValue = $firstCostService['cost'][0]['value'] ?? ($weightKg * 3000);
                    $serviceName = $firstCostService['service'] ?? 'REG';

                    return [
                        'shipping_cost' => (float) $costValue,
                        'courier' => strtoupper($courier),
                        'service' => $serviceName,
                        'is_fallback' => false,
                    ];
                }
            }
        } catch (\Exception $e) {
            Log::warning('RajaOngkir API Request Failed: ' . $e->getMessage());
        }

        // Fallback jika API error
        $cost = max(10000, $weightKg * 3000);
        return [
            'shipping_cost' => (float) $cost,
            'courier' => strtoupper($courier),
            'service' => 'REG (Fallback)',
            'is_fallback' => true,
        ];
    }
}
