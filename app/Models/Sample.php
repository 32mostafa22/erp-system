<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sample extends Model
{
    use HasFactory;

    protected $fillable = [
        'lab_order_id',
        'lab_order_test_id',
        'barcode',
        'sample_type',
        'status',
        'received_by',
        'received_at',
        'fasting_verified',
        'fasting_warning',
        'notes',
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'fasting_verified' => 'boolean',
    ];

    public function labOrder()
    {
        return $this->belongsTo(LabOrder::class);
    }

    public function labOrderTest()
    {
        return $this->belongsTo(LabOrderTest::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function result()
    {
        return $this->hasOne(TestResult::class);
    }
}

