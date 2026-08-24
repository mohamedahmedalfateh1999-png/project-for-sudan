<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farm extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'state_id',
        'city_id',
        'latitude',
        'longitude',
        'area_feddan',
        'description',
        'irrigation_type', // مطري (Rainfed), مروي (Irrigated), محوري (Pivot)
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function productionRecords()
    {
        return $this->hasMany(ProductionRecord::class);
    }

    public function location()
    {
        return $this->hasOne(Location::class);
    }
}
