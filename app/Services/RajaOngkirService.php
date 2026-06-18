<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RajaOngkirService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.rajaongkir.key');
        $this->baseUrl = config('services.rajaongkir.base_url', 'https://api.rajaongkir.com/starter');
    }

    /**
     * Get all provinces in Indonesia.
     *
     * @return array
     */
    public function getProvinces(): array
    {
        if (empty($this->apiKey)) {
            Log::warning('RajaOngkir API Key is not set. Returning dummy data.');
            return $this->getDummyProvinces();
        }

        try {
            $response = Http::withHeaders([
                'key' => $this->apiKey
            ])->timeout(10)->get("{$this->baseUrl}/province");

            if ($response->failed()) {
                Log::error('RajaOngkir getProvinces failed: ' . $response->body());
                return $this->getDummyProvinces();
            }

            return $response->json('rajaongkir.results') ?? $this->getDummyProvinces();
        } catch (\Exception $e) {
            Log::error('RajaOngkir getProvinces exception: ' . $e->getMessage());
            return $this->getDummyProvinces();
        }
    }

    /**
     * Get cities in Indonesia. Optional filter by province ID.
     *
     * @param string|int|null $provinceId
     * @return array
     */
    public function getCities($provinceId = null): array
    {
        if (empty($this->apiKey)) {
            Log::warning('RajaOngkir API Key is not set. Returning dummy data.');
            return $this->getDummyCities($provinceId);
        }

        $url = "{$this->baseUrl}/city";
        if ($provinceId) {
            $url .= "?province={$provinceId}";
        }

        try {
            $response = Http::withHeaders([
                'key' => $this->apiKey
            ])->timeout(10)->get($url);

            if ($response->failed()) {
                Log::error('RajaOngkir getCities failed: ' . $response->body());
                return $this->getDummyCities($provinceId);
            }

            return $response->json('rajaongkir.results') ?? $this->getDummyCities($provinceId);
        } catch (\Exception $e) {
            Log::error('RajaOngkir getCities exception: ' . $e->getMessage());
            return $this->getDummyCities($provinceId);
        }
    }

    /**
     * Calculate shipping cost.
     *
     * @param string|int $origin
     * @param string|int $destination
     * @param int $weight (in grams)
     * @param string $courier (jne, pos, tiki)
     * @return array
     */
    public function calculateCost($origin, $destination, int $weight, string $courier): array
    {
        if (empty($this->apiKey)) {
            Log::warning('RajaOngkir API Key is not set. Returning dummy data.');
            return $this->getDummyCost($courier);
        }

        try {
            $response = Http::withHeaders([
                'key' => $this->apiKey
            ])->timeout(10)->post("{$this->baseUrl}/cost", [
                'origin' => $origin,
                'destination' => $destination,
                'weight' => $weight,
                'courier' => strtolower($courier),
            ]);

            if ($response->failed()) {
                Log::error('RajaOngkir calculateCost failed: ' . $response->body());
                return $this->getDummyCost($courier);
            }

            return $response->json('rajaongkir.results') ?? $this->getDummyCost($courier);
        } catch (\Exception $e) {
            Log::error('RajaOngkir calculateCost exception: ' . $e->getMessage());
            return $this->getDummyCost($courier);
        }
    }

    // --- Dummy Data Fallbacks for Local Testing ---

    private function getDummyProvinces(): array
    {
        return [
            ['province_id' => '5', 'province' => 'DI Yogyakarta'],
            ['province_id' => '6', 'province' => 'DKI Jakarta'],
            ['province_id' => '9', 'province' => 'Jawa Barat'],
            ['province_id' => '10', 'province' => 'Jawa Tengah'],
            ['province_id' => '11', 'province' => 'Jawa Timur'],
        ];
    }

    private function getDummyCities($provinceId = null): array
    {
        $allCities = [
            ['city_id' => '39', 'province_id' => '5', 'province' => 'DI Yogyakarta', 'type' => 'Kabupaten', 'city_name' => 'Bantul', 'postal_code' => '55715'],
            ['city_id' => '418', 'province_id' => '5', 'province' => 'DI Yogyakarta', 'type' => 'Kota', 'city_name' => 'Yogyakarta', 'postal_code' => '55111'],
            ['city_id' => '152', 'province_id' => '6', 'province' => 'DKI Jakarta', 'type' => 'Kota', 'city_name' => 'Jakarta Pusat', 'postal_code' => '10540'],
            ['city_id' => '153', 'province_id' => '6', 'province' => 'DKI Jakarta', 'type' => 'Kota', 'city_name' => 'Jakarta Selatan', 'postal_code' => '12230'],
            ['city_id' => '22', 'province_id' => '9', 'province' => 'Jawa Barat', 'type' => 'Kota', 'city_name' => 'Bandung', 'postal_code' => '40111'],
            ['city_id' => '398', 'province_id' => '10', 'province' => 'Jawa Tengah', 'type' => 'Kota', 'city_name' => 'Semarang', 'postal_code' => '50111'],
            ['city_id' => '444', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kota', 'city_name' => 'Surabaya', 'postal_code' => '60111'],
        ];

        if ($provinceId) {
            return array_values(array_filter($allCities, function ($city) use ($provinceId) {
                return $city['province_id'] == $provinceId;
            }));
        }

        return $allCities;
    }

    private function getDummyCost($courier): array
    {
        $courierName = match(strtolower($courier)) {
            'pos' => 'POS Indonesia (POS)',
            'tiki' => 'Citra Van Titipan Kilat (TIKI)',
            default => 'Jalur Nugraha Ekakurir (JNE)'
        };

        return [
            [
                'code' => strtolower($courier),
                'name' => $courierName,
                'costs' => [
                    [
                        'service' => 'REG',
                        'description' => 'Layanan Reguler (Dummy Data)',
                        'cost' => [
                            [
                                'value' => 15000,
                                'etd' => '2-3',
                                'note' => ''
                            ]
                        ]
                    ],
                    [
                        'service' => 'YES',
                        'description' => 'Yakin Esok Sampai (Dummy Data)',
                        'cost' => [
                            [
                                'value' => 25000,
                                'etd' => '1-1',
                                'note' => ''
                            ]
                        ]
                    ]
                ]
            ]
        ];
    }
}
