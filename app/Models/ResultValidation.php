<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultValidation extends Model
{
    use HasFactory;

    protected $fillable = [
        'lab_order_id',
        'doctor_id',
        'status',
        'medical_notes',
        'validated_by',
        'validated_at',
    ];

    protected $casts = [
        'validated_at' => 'datetime',
    ];

    public function labOrder()
    {
        return $this->belongsTo(LabOrder::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
}

