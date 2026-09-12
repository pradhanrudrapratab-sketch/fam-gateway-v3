<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'is_admin', 'avatar', 'google_id', 'firebase_uid', 'trial_started_at', 'trial_expires_at', 'premium_status', 'premium_started_at', 'premium_expires_at', 'account_status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'trial_started_at' => 'datetime',
            'trial_expires_at' => 'datetime',
            'premium_started_at' => 'datetime',
            'premium_expires_at' => 'datetime',
        ];
    }

    public function apiUser()
    {
        return $this->hasOne(ApiUser::class);
    }
}
