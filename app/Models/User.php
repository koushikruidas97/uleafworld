<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    protected $fillable = [
        'name', 'email', 'password', 'role', 'user_id', 'referral_code',
        'email_verified_at', 'is_active', 'mobile', 'gurdian', 'dob',
        'gender', 'country', 'state','parent_id','created_by','side','sponsor_id'
    ];

    protected $hidden = ['password'];

    public static function boot()
    {
        parent::boot();
    
        static::creating(function ($user) {
            // Set prefix based on role
            $prefix = $user->role === 'agent' ? 'UW' : 'GEN';
    
            // Generate user_id with prefix + unique 6-digit number
            do {
                $randomNumber = mt_rand(100000, 999999); // ensures 6 digits
                $randomUserId = $prefix . $randomNumber; // e.g., AU123456
            } while (self::where('user_id', $randomUserId)->exists());
    
            $user->user_id = $randomUserId;
    
            // Generate unique referral code (8-character alphanumeric)
            do {
                $referralCode = strtoupper(Str::random(8));
            } while (self::where('referral_code', $referralCode)->exists());
    
            $user->referral_code = $referralCode;
        });
    }
   public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }
    
    public function children()
    {
        return $this->hasMany(User::class, 'parent_id');
    }
    public function topups()
    {
        return $this->hasMany(Topup::class, 'user_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function fastTrackAchiever()
    {
        return $this->hasOne(FastTrackAchiever::class, 'user_id');
    }


}
