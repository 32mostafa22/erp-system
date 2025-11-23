<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'total_orders',
        'total_invoices',
        'paid_amount',
        'remaining_amount',
        'period_from',
        'period_to',
    ];

    protected $casts = [
        'total_invoices' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'period_from' => 'date',
        'period_to' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}

