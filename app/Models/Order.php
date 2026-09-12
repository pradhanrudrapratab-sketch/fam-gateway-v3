<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'public_token',
        'upi_id',
        'amount',
        'status',
        'utr',
        'transaction_id',
        'webhook_event_id',
        'sender_name',
        'payment_time',
        'slug',
        'redirect_url',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'amount' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
