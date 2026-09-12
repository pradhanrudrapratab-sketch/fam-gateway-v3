<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiUser extends Model
{
    protected $fillable = [
        'user_id',
        'api_key',
        'api_key_last4',
        'gmail_user',
        'gmail_pass',
        'fampay_upi',
        'status',
        'expires_at',
    ];

    protected $hidden = [
        'api_key',
        'gmail_pass',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        // Phase 5: never expose the Gmail App Password as plaintext at rest.
        'gmail_pass' => 'encrypted',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
