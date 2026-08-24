<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Farm;
use App\Models\Product;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index(Request $request)
    {
        $locations = Location::with(['company', 'farm.products.inventory', 'state', 'city'])->get();

        $points = $locations->map(function ($loc) {
            $farm = $loc->farm;
            $products = $farm ? $farm->products()->where('status', 'approved')->get() : collect();

            return [
                'id' => $loc->id,
                'name' => $loc->warehouse_name ?: ($farm ? $farm->name : ($loc->company ? $loc->company->name : 'موقع زراعي')),
                'type' => $loc->type, // farm, warehouse, company
                'latitude' => (float) $loc->latitude,
                'longitude' => (float) $loc->longitude,
                'address' => $loc->address,
                'state_name' => $loc->state ? $loc->state->name : '',
                'city_name' => $loc->city ? $loc->city->name : '',
                'company_name' => $loc->company ? $loc->company->name : '',
                'products' => $products->map(function ($p) {
                    return [
                        'id' => $p->id,
                        'name' => $p->name,
                        'quality' => $p->quality,
                        'price' => $p->price,
                        'unit' => $p->unit,
                        'quantity' => $p->quantity,
                        'image' => $p->image,
                    ];
                }),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $points,
        ]);
    }
}
