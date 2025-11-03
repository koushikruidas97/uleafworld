<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class BinaryArchiver extends Model
{
    protected $fillable = [
        'sponsor_id',
        'left_user_id',
        'left_user_parent_id',
        'right_user_id',
        'right_user_parent_id',
        'status',
        'amount',
        'note',
        'matched_at',
        'child_id'
    ];

    public function sponsor() { return $this->belongsTo(User::class, 'sponsor_id'); }
    public function leftUser() { return $this->belongsTo(User::class, 'left_user_id'); }
    public function rightUser() { return $this->belongsTo(User::class, 'right_user_id'); }

    // ✅ Add parent relationships
    public function leftUserParent() { return $this->belongsTo(User::class, 'left_user_parent_id'); }
    public function rightUserParent() { return $this->belongsTo(User::class, 'right_user_parent_id'); }
}
