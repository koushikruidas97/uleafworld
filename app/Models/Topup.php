<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topup extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'amount',
        'invested_at',
        'created_by',
        'closed_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    protected $casts = [
        'invested_at' => 'datetime',
    ];
    
    public function settlements()
    {
        return $this->hasMany(VoucherSettlement::class);
    }
    protected $dates = ['closed_at'];



}
