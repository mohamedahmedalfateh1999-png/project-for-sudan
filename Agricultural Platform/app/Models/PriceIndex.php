<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceIndex extends Model
{
    use HasFactory;

    protected $fillable = [
        'crop_name',
        'category_id',
        'product_id',
        'average_price',
        'minimum_price',
        'maximum_price',
        'reference_price',
        'change_percentage',
        'unit',
        'date',
        'market_state', // مستقر (Stable), صاعد (Bullish), هابط (Bearish)
    ];

    protected $casts = [
        'average_price' => 'decimal:2',
        'minimum_price' => 'decimal:2',
        'maximum_price' => 'decimal:2',
        'reference_price' => 'decimal:2',
        'change_percentage' => 'decimal:2',
        'date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
