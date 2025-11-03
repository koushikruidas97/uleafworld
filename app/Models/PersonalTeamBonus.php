<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalTeamBonus extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'topup_user_id',
        'level',
        'bp',
        'bonus_percentage',
        'amount',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function topupUser()
    {
        return $this->belongsTo(User::class, 'topup_user_id');
    }
}
