<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'buyer_id',
        'company_id',
        'product_id',
        'buyer_name',
        'buyer_phone',
        'buyer_email',
        'requested_quantity',
        'target_price',
        'delivery_location',
        'delivery_date',
        'message',
        'supplier_response',
        'quoted_price',
        'status', // pending, responded, accepted, rejected, completed
    ];

    protected $casts = [
        'requested_quantity' => 'decimal:2',
        'target_price' => 'decimal:2',
        'quoted_price' => 'decimal:2',
        'delivery_date' => 'date',
    ];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
