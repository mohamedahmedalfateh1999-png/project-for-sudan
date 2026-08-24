<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';

    protected $fillable = [
        'product_id',
        'warehouse_name',
        'quantity',
        'minimum_threshold',
        'last_updated',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'minimum_threshold' => 'decimal:2',
        'last_updated' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
