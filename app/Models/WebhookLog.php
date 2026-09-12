<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    protected $fillable = [
        'webhook_id',
        'event_id',
        'order_id',
        'attempt',
        'payload',
        'response_code',
        'response_body',
        'status',
        'delivered_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'delivered_at' => 'datetime',
        'attempt' => 'integer',
    ];

    public function webhook()
    {
        return $this->belongsTo(Webhook::class);
    }
}
