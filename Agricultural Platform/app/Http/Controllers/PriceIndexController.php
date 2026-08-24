<?php

namespace App\Http\Controllers;

use App\Models\PriceIndex;
use App\Models\Product;
use App\Models\Price;
use Illuminate\Http\Request;

class PriceIndexController extends Controller
{
    public function index(Request $request)
    {
        $indexes = PriceIndex::with('category', 'product')
            ->orderBy('date', 'desc')
            ->get();

        // Calculate summary statistics
        $cropsSummary = $indexes->groupBy('crop_name')->map(function ($items) {
            $latest = $items->first();
            return [
                'crop_name' => $latest->crop_name,
                'average_price' => $latest->average_price,
                'minimum_price' => $latest->minimum_price,
                'maximum_price' => $latest->maximum_price,
                'reference_price' => $latest->reference_price,
                'change_percentage' => $latest->change_percentage,
                'unit' => $latest->unit,
                'date' => $latest->date,
                'market_state' => $latest->market_state,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data' => $cropsSummary,
            'history' => $indexes,
        ]);
    }

    public function updateReferencePrice(Request $request)
    {
        $validated = $request->validate([
            'crop_name' => 'required|string',
            'reference_price' => 'required|numeric|min:0',
        ]);

        $index = PriceIndex::where('crop_name', $validated['crop_name'])->latest()->first();

        if ($index) {
            $index->update([
                'reference_price' => $validated['reference_price'],
            ]);
        }

        // Also update matching products' reference price
        Product::where('name', 'like', "%{$validated['crop_name']}%")
            ->update(['reference_price' => $validated['reference_price']]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث السعر الاسترشادي الوطني بنجاح',
            'data' => $index,
        ]);
    }
}
