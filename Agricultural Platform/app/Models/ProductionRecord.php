<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_id',
        'product_id',
        'quantity',
        'unit',
        'production_date',
        'season', // الخريف (Autumn), الشتوي (Winter), الصيفي (Summer)
        'cultivated_area_feddan',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'cultivated_area_feddan' => 'decimal:2',
        'production_date' => 'date',
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
