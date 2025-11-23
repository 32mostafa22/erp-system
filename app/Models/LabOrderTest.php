<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabOrderTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'lab_order_id',
        'test_id',
        'price',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function labOrder()
    {
        return $this->belongsTo(LabOrder::class);
    }

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function sample()
    {
        return $this->hasOne(Sample::class);
    }

    public function result()
    {
        return $this->hasOne(TestResult::class);
    }
}

