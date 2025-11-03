<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    protected $fillable = ['investor_id', 'plan_id', 'amount', 'invested_at','closed_at'];

    public function investor()
    {
        return $this->belongsTo(User::class, 'investor_id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
