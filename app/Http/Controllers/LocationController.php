<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Devfaysal\BangladeshGeocode\Models\Division;
use Devfaysal\BangladeshGeocode\Models\District;
use Devfaysal\BangladeshGeocode\Models\Upazila;

class LocationController extends Controller
{
    // ✅ Get all Divisions
    public function getAllDivisions(): JsonResponse
    {
        $divisions = Division::select('id', 'name', 'bn_name')->get();
        return response()->json($divisions);
    }

    // ✅ Get Districts by Division ID
    public function getDistricts($divisionId): JsonResponse
    {
        $division = Division::find($divisionId);

        if (!$division) {
            return response()->json(['error' => 'Division not found'], 404);
        }

        $districts = $division->districts()->select('id', 'name', 'bn_name')->get();
        return response()->json($districts);
    }

    // ✅ Get Upazilas by District ID
    public function getSubdistricts($districtId): JsonResponse
    {
        $district = District::find($districtId);

        if (!$district) {
            return response()->json(['error' => 'District not found'], 404);
        }

        $upazilas = $district->upazilas()->select('id', 'name', 'bn_name')->get();
        return response()->json($upazilas);
    }

    // ✅ Get Unions by Upazila ID
    public function getUnions($upazilaId): JsonResponse
    {
        $upazila = Upazila::find($upazilaId);

        if (!$upazila) {
            return response()->json(['error' => 'Upazila not found'], 404);
        }

        $unions = $upazila->unions()->select('id', 'name', 'bn_name')->get();
        return response()->json($unions);
    }
}

