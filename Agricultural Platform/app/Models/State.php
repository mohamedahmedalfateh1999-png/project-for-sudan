<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'latitude', 'longitude'];

    public $timestamps = false;

    public function cities()
    {
        return $this->hasMany(City::class);
    }

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function farms()
    {
        return $this->hasMany(Farm::class);
    }
}
