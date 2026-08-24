<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QualityCertificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'certificate_number',
        'issuing_authority',
        'quality_type', // عضوي (Organic), خالي من المبيدات (Pesticide Free), آيزو (ISO 22000), صادر موثق (Export Certified)
        'file',
        'status', // pending, approved, rejected
        'rejection_reason',
        'approved_by',
        'approved_at',
        'expires_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'expires_at' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
