<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UleafGlobalMatchingBonus extends Model
{
    protected $fillable = ['user_id', 'points', 'amount', 'bonus_date'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
