<?php

namespace App\Services;

use App\Models\Product;
use App\Models\PriceIndex;
use App\Models\Price;

class PriceIndexService
{
    /**
     * Recalculate price index for a specific crop based on current market listings.
     */
    public function recalculateForCrop(string $cropName): ?PriceIndex
    {
        $products = Product::where('name', 'like', "%{$cropName}%")
            ->where('status', 'approved')
            ->get();

        if ($products->isEmpty()) {
            return null;
        }

        $avg = $products->avg('price');
        $min = $products->min('price');
        $max = $products->max('price');
        $ref = $products->avg('reference_price') ?: $avg;

        $previous = PriceIndex::where('crop_name', $cropName)->latest()->first();
        $change = 0;
        if ($previous && $previous->average_price > 0) {
            $change = round((($avg - $previous->average_price) / $previous->average_price) * 100, 2);
        }

        $state = 'مستقر';
        if ($change > 1.5) $state = 'صاعد';
        elseif ($change < -1.5) $state = 'هابط';

        return PriceIndex::create([
            'crop_name' => $cropName,
            'category_id' => $products->first()->category_id,
            'product_id' => $products->first()->id,
            'average_price' => round($avg, 2),
            'minimum_price' => round($min, 2),
            'maximum_price' => round($max, 2),
            'reference_price' => round($ref, 2),
            'change_percentage' => $change,
            'unit' => $products->first()->unit,
            'date' => now()->toDateString(),
            'market_state' => $state,
        ]);
    }
}
