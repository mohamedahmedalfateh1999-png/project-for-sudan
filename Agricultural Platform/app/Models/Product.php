<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'farm_id',
        'category_id',
        'name',
        'description',
        'quality', // درجة أولى (Grade A), صادر (Export Grade), استهلاك محلي (Local Consumption)
        'quantity',
        'unit', // طن, قنطار, جوال, كجم, صندوق
        'price',
        'reference_price',
        'image',
        'status', // pending, approved, rejected
        'rejection_reason',
        'harvest_date',
        'state_id',
        'city_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'reference_price' => 'decimal:2',
        'quantity' => 'decimal:2',
        'harvest_date' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }

    public function prices()
    {
        return $this->hasMany(Price::class);
    }

    public function qualityCertificates()
    {
        return $this->hasMany(QualityCertificate::class);
    }

    public function quoteRequests()
    {
        return $this->hasMany(QuoteRequest::class);
    }

    public function priceIndexes()
    {
        return $this->hasMany(PriceIndex::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
