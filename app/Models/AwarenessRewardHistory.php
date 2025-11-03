<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwarenessRewardHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'reward_id',
        'user_id',
        'bonus_date',
        'amount',
    ];

    protected $casts = [
        'bonus_date' => 'date',
    ];

    public function reward()
    {
        return $this->belongsTo(AwarenessReward::class, 'reward_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
