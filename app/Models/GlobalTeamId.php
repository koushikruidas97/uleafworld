<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GlobalTeamId extends Model
{
    protected $fillable = [
        'external_id','owner_user_id','parent_id','current_level','is_closed','status'
    ];
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }
    
    public function children()
    {
        return $this->hasMany(GlobalTeamId::class, 'parent_id')->with('children','owner');
    }

}
