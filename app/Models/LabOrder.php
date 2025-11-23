<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LabOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'patient_id',
        'doctor_id',
        'company_id',
        'created_by',
        'subtotal',
        'doctor_discount',
        'company_discount',
        'total',
        'payment_method',
        'status',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'doctor_discount' => 'decimal:2',
        'company_discount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($labOrder) {
            if (empty($labOrder->order_number)) {
                $labOrder->order_number = 'REQ-' . date('Y') . '-' . strtoupper(Str::random(6));
            }
        });
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tests()
    {
        return $this->hasMany(LabOrderTest::class);
    }

    public function samples()
    {
        return $this->hasMany(Sample::class);
    }

    public function results()
    {
        return $this->hasMany(TestResult::class);
    }

    public function validation()
    {
        return $this->hasOne(ResultValidation::class);
    }
}

