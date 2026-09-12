<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case SUCCESS = 'success';
    case EXPIRED = 'expired';
    case FAILED = 'failed';
}
