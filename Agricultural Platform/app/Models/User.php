<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // ministry_admin, company, farm_owner, buyer
        'phone',
        'status', // active, pending, suspended
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isMinistryAdmin(): bool
    {
        return $this->role === 'ministry_admin';
    }

    public function isCompany(): bool
    {
        return $this->role === 'company' || $this->role === 'farm_owner';
    }

    public function isBuyer(): bool
    {
        return $this->role === 'buyer';
    }

    public function company()
    {
        return $this->hasOne(Company::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function quoteRequests()
    {
        return $this->hasMany(QuoteRequest::class, 'buyer_id');
    }
}
