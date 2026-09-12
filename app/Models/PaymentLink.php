<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentLink extends Model
{
    protected $fillable = [
        'user_id',
        'slug',
        'amount',
        'status',
        'redirect_url',
        'expires_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function events()
    {
        return $this->hasMany(PaymentLinkEvent::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active'
            && (!$this->expires_at || !$this->expires_at->isPast());
    }
}
