<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\RajaOngkirService;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    protected $rajaOngkirService;

    public function __construct(RajaOngkirService $rajaOngkirService)
    {
        $this->rajaOngkirService = $rajaOngkirService;
    }

    /**
     * Get list of provinces.
     */
    public function getProvinces()
    {
        $provinces = $this->rajaOngkirService->getProvinces();
        return response()->json($provinces);
    }

    /**
     * Get list of cities.
     */
    public function getCities(Request $request)
    {
        $provinceId = $request->query('province_id');
        \Illuminate\Support\Facades\Log::info('Fetching cities for province_id: ' . $provinceId);
        $cities = $this->rajaOngkirService->getCities($provinceId);
        \Illuminate\Support\Facades\Log::info('Cities returned: ' . count($cities));
        return response()->json($cities);
    }
}
