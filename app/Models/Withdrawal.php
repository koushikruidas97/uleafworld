<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;

    protected $table = 'withdrawals';

    protected $fillable = [
        'agent_id',
        'wallet_name',
        'amount',
        'pay_through',
        'bank_name',
        'acc_name',
        'acc_no',
        'ifsc',
        'pan_no',
        'redeem_with',
        'status',
        'created_at',
        'updated_at',
    ];

    /**
     * Relationship: Each withdrawal belongs to an agent (user)
     */
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    /**
     * Accessor: Format amount neatly
     */
    public function getFormattedAmountAttribute()
    {
        return '₹ ' . number_format($this->amount, 2);
    }

    /**
     * Scope: Filter by status (optional helper)
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Filter by agent ID
     */
    public function scopeAgent($query, $agentId)
    {
        return $query->where('agent_id', $agentId);
    }
}
