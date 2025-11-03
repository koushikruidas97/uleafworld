<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwarenessReward extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'topup_id',
        'daily_bonus',
        'total_days',
        'remaining_days',
        'start_date',
        'status',
    ];
}
