<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletHistory extends Model
{
    use HasFactory;

    protected $table = 'wallet_histories';

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'amount',
        'type',
        'note',
    ];

    /**
     * Relation: The user who received this wallet transaction
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper method to log a wallet transaction
     *
     * @param int $userId
     * @param float $amount
     * @param string $type
     * @param string|null $note
     * @return WalletHistory
     */
    public static function log($userId, $amount, $type = 'other', $note = null)
    {
        return self::create([
            'user_id' => $userId,
            'amount'  => $amount,
            'type'    => $type,
            'note'    => $note,
        ]);
    }
}
