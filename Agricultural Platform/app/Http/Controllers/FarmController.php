<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use App\Models\Location;
use Illuminate\Http\Request;

class FarmController extends Controller
{
    public function index(Request $request)
    {
        $query = Farm::with(['company', 'state', 'city', 'products']);

        if ($request->filled('state_id')) {
            $query->where('state_id', $request->state_id);
        }

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'state_id' => 'required|exists:states,id',
            'city_id' => 'required|exists:cities,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'area_feddan' => 'required|numeric|min:1',
            'irrigation_type' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        $company = $request->user()->company;
        if (!$company) {
            return response()->json(['success' => false, 'message' => 'غير مصرح'], 403);
        }

        $farm = Farm::create([
            'company_id' => $company->id,
            'name' => $validated['name'],
            'state_id' => $validated['state_id'],
            'city_id' => $validated['city_id'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'area_feddan' => $validated['area_feddan'],
            'irrigation_type' => $validated['irrigation_type'] ?? 'ري محوري',
            'description' => $validated['description'] ?? null,
        ]);

        Location::create([
            'company_id' => $company->id,
            'farm_id' => $farm->id,
            'warehouse_name' => $farm->name,
            'type' => 'farm',
            'latitude' => $farm->latitude,
            'longitude' => $farm->longitude,
            'address' => $farm->description,
            'state_id' => $farm->state_id,
            'city_id' => $farm->city_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المزرعة والموقع الجغرافي بنجاح',
            'data' => $farm->load('state', 'city'),
        ], 201);
    }

    public function show($id)
    {
        $farm = Farm::with(['company', 'state', 'city', 'products.inventory', 'productionRecords'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $farm,
        ]);
    }
}
