<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentLinkEvent extends Model
{
    protected $fillable = [
        'payment_link_id',
        'user_id',
        'order_id',
        'event_type',
        'visitor_hash',
        'user_agent_hash',
        'referer',
    ];

    public function paymentLink()
    {
        return $this->belongsTo(PaymentLink::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
