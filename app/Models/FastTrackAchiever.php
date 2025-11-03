<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FastTrackAchiever extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_amount',
        'earned_amount',
        'max_earning',
        'active',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
}
