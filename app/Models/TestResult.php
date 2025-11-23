<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'lab_order_id',
        'lab_order_test_id',
        'sample_id',
        'result_value',
        'unit',
        'normal_range',
        'flag',
        'notes',
        'entered_by',
        'entered_at',
    ];

    protected $casts = [
        'entered_at' => 'datetime',
    ];

    public function labOrder()
    {
        return $this->belongsTo(LabOrder::class);
    }

    public function labOrderTest()
    {
        return $this->belongsTo(LabOrderTest::class);
    }

    public function sample()
    {
        return $this->belongsTo(Sample::class);
    }

    public function enteredBy()
    {
        return $this->belongsTo(User::class, 'entered_by');
    }
}

