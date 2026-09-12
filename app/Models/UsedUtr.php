<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsedUtr extends Model
{
    protected $fillable = [
        'merchant_id',
        'api_key',
        'utr',
        'transaction_id',
        'order_id',
        'amount',
        'used_at',
    ];

    protected $casts = [
        'amount' => 'integer',
        'used_at' => 'datetime',
    ];
}
