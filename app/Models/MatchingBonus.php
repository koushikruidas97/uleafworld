<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchingBonus extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'topup_user_id',  
        'pairs',
        'amount',
        'bonus_date'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
