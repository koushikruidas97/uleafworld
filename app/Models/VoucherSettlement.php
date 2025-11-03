<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherSettlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'topup_id',
        'month',
        'is_settled',
    ];

    // Relation (optional) if you want to access Topup data from here
    public function topup()
    {
        return $this->belongsTo(Topup::class);
    }
}
