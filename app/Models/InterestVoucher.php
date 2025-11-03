<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InterestVoucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'investment_id',
        'investor_id',
        'interest_amount',
        'month',
        'settled',       // New field
        'closed_at',     // New field
    ];

    protected $casts = [
        'month' => 'date',
        'settled' => 'boolean',
        'closed_at' => 'datetime',
    ];

    public function investment()
    {
        return $this->belongsTo(Investment::class);
    }

    public function investor()
    {
        return $this->belongsTo(User::class, 'investor_id');
    }
}
