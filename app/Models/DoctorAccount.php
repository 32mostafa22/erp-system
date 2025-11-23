<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'total_cases',
        'total_amount',
        'commission_percentage',
        'total_commission',
        'paid_amount',
        'remaining_amount',
        'period_from',
        'period_to',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'commission_percentage' => 'decimal:2',
        'total_commission' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'period_from' => 'date',
        'period_to' => 'date',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}

