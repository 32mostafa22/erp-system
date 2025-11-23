<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestRange extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_id',
        'gender',
        'min_age',
        'max_age',
        'normal_range',
        'unit',
    ];

    public function test()
    {
        return $this->belongsTo(Test::class);
    }
}

