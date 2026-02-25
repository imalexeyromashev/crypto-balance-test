<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CryptoTransaction extends Model
{
    protected $fillable = [
        'user_id', 'txid', 'type', 'amount',
        'old_balance', 'new_balance', 'description'
    ];

    protected $casts = [
        'amount' => 'decimal:8',
        'old_balance' => 'decimal:8',
        'new_balance' => 'decimal:8',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
