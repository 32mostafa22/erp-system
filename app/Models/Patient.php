<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'full_name',
        'gender',
        'birth_date',
        'age',
        'mobile',
        'address',
        'national_id',
        'medical_notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function labOrders()
    {
        return $this->hasMany(LabOrder::class);
    }

    public function getPreviousVisitsCountAttribute()
    {
        return $this->labOrders()->count();
    }
}

