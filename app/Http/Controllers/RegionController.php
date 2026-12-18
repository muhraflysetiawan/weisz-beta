<?php

namespace App\Http\Controllers;

use App\Services\IndonesiaRegionService;
use Illuminate\Http\JsonResponse;

class RegionController extends Controller
{
    public function __construct(public IndonesiaRegionService $regions) {}

    public function regencies(string $provinceCode): JsonResponse
    {
        return response()->json([
            'data' => $this->regions->getRegencies($provinceCode),
        ]);
    }

    public function villages(string $regencyCode): JsonResponse
    {
        return response()->json([
            'data' => $this->regions->getVillagesByRegency($regencyCode),
        ]);
    }
}
