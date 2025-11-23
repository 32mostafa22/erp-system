<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryWarning extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_name',
        'item_type',
        'current_quantity',
        'minimum_quantity',
        'warning_level',
        'is_resolved',
    ];

    protected $casts = [
        'is_resolved' => 'boolean',
    ];
}

