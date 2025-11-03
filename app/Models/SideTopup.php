<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SideTopup extends Model
{
    use HasFactory;

    protected $table = 'side_topups';

    protected $fillable = [
        'user_id',
        'side',
        'topup_user_id',
        'time',
    ];

    protected $casts = [
        'time' => 'datetime',
    ];

    // Sponsor (the user who gets matching)
    public function sponsor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // The user who did the topup
    public function topupUser()
    {
        return $this->belongsTo(User::class, 'topup_user_id');
    }
}
