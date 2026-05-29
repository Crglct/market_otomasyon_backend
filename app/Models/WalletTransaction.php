<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $fillable = [

        'wallet_id',
        'type',
        'amount',
        'current_balance',
        'description',
        'reference_type',
        'reference_id'
    ];

    protected $casts = [

        'amount' => 'decimal:2',

        'current_balance' => 'decimal:2',
    ];


    public function wallet()
    {
        return $this->belongsTo(
            Wallet::class
        );
    }
}