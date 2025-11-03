<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = ['user_id', 'parent_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(Agent::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Agent::class, 'parent_id');
    }
    
    // In Agent.php model
    public function downlineAgents()
    {
        $downlines = collect();
    
        $children = Agent::where('parent_id', $this->id)->get();
    
        foreach ($children as $child) {
            $downlines->push($child);
            $downlines = $downlines->merge($child->downlineAgents()); // recursion
        }
    
        return $downlines;
    }

}
