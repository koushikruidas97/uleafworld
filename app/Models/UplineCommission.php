<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UplineCommission extends Model
{
    protected $fillable = [
        'topup_id',
        'from_user_id',
        'to_user_id',
        'level',
        'percentage',
        'amount',
        'date',
    ];

    public function topup() {
        return $this->belongsTo(Topup::class);
    }

    public function fromUser() {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser() {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
