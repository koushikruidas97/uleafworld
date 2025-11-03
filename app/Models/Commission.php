<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    protected $fillable = ['investment_id', 'agent_id', 'amount', 'level','settled_at','month'];

    public function investment()
    {
        return $this->belongsTo(Investment::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
