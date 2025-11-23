<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'discount_percentage',
        'payment_type',
        'is_active',
    ];

    protected $casts = [
        'discount_percentage' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function labOrders()
    {
        return $this->hasMany(LabOrder::class);
    }

    public function accounts()
    {
        return $this->hasMany(CompanyAccount::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}

