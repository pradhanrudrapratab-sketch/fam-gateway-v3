<?php

namespace App\Enums;

enum SubscriptionPaymentStatus: string
{
    case PENDING = 'pending';
    case VERIFIED = 'verified';
    case EXPIRED = 'expired';
    case FAILED = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::VERIFIED => 'Verified',
            self::EXPIRED => 'Expired',
            self::FAILED => 'Failed',
        };
    }
}
