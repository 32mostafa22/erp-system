<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialization',
        'phone',
        'email',
        'address',
        'commission_percentage',
        'is_active',
    ];

    protected $casts = [
        'commission_percentage' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function labOrders()
    {
        return $this->hasMany(LabOrder::class);
    }

    public function resultValidations()
    {
        return $this->hasMany(ResultValidation::class);
    }

    public function accounts()
    {
        return $this->hasMany(DoctorAccount::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}

