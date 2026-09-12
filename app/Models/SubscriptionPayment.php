<?php

namespace App\Models;

use App\Enums\SubscriptionPaymentStatus;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPayment extends Model
{
    protected $fillable = [
        'user_id',
        'payment_id',
        'public_token',
        'amount',
        'status',
        'utr',
        'transaction_id',
        'sender_name',
        'payment_time',
        'expires_at',
        'verified_at',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'integer',
        'expires_at' => 'datetime',
        'payment_time' => 'datetime',
        'verified_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isPending(): bool
    {
        return $this->status === SubscriptionPaymentStatus::PENDING->value
            && $this->expires_at?->isFuture();
    }
}
