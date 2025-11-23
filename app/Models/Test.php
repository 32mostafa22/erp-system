<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_category_id',
        'name_ar',
        'name_en',
        'sample_type',
        'requires_fasting',
        'fasting_hours',
        'preferred_time',
        'unit',
        'normal_range',
        'notes',
        'price',
        'is_active',
    ];

    protected $casts = [
        'requires_fasting' => 'boolean',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(TestCategory::class);
    }

    public function ranges()
    {
        return $this->hasMany(TestRange::class);
    }

    public function labOrderTests()
    {
        return $this->hasMany(LabOrderTest::class);
    }
}

