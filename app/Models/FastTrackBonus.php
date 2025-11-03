<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FastTrackBonus extends Model
{
    use HasFactory;

    protected $table = 'fast_track_bonuses';

    protected $fillable = [
        'user_id',
        'amount',
        'bonus_date',
        'from_topup_id',
    ];
    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_topup_id');
    }

}
