<?php

namespace App\Services\Payment;

use App\Enums\OrderStatus;
use App\Models\ApiUser;
use App\Models\Order;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    public const EXPIRY_MINUTES = 10;
    public const MAX_DYNAMIC_PAISE = 99;

    /**
     * Create an order using integer paise and a concurrency-safe amount reservation.
     */
    public function createForApiUser(
        ApiUser $apiUser,
        int $requestedAmountPaise,
        ?string $redirectUrl = null,
        ?string $receipt = null
    ): Order {
        if ($requestedAmountPaise < 100) {
            throw new RuntimeException('Minimum order amount is ₹1.00.');
        }

        return DB::transaction(function () use ($apiUser, $requestedAmountPaise, $redirectUrl, $receipt): Order {
            // Serialize allocations per merchant so two simultaneous requests cannot
            // reserve the same dynamic amount.
            $lockedApiUser = ApiUser::query()->whereKey($apiUser->id)->lockForUpdate()->firstOrFail();

            if ($lockedApiUser->status !== 'active' || ($lockedApiUser->expires_at && $lockedApiUser->expires_at->isPast())) {
                throw new RuntimeException('API configuration is suspended or expired.');
            }

            $amountPaise = $this->allocateAmount($lockedApiUser->user_id, $requestedAmountPaise);
            $orderId = $this->generateOrderId();
            $publicToken = 'pay_' . Str::random(48);

            return Order::create([
                'user_id' => $lockedApiUser->user_id,
                'order_id' => $orderId,
                'public_token' => $publicToken,
                'upi_id' => $lockedApiUser->fampay_upi ?: 'test@fam',
                'amount' => $amountPaise,
                'status' => OrderStatus::PENDING->value,
                'redirect_url' => $redirectUrl,
                'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
            ]);
        });
    }

    public function createForPaymentLink(
        ApiUser $apiUser,
        int $requestedAmountPaise,
        ?string $redirectUrl,
        string $slug
    ): Order {
        if ($requestedAmountPaise < 1) {
            throw new RuntimeException('Payment link amount must be positive.');
        }

        return DB::transaction(function () use ($apiUser, $requestedAmountPaise, $redirectUrl, $slug): Order {
            $lockedApiUser = ApiUser::query()->whereKey($apiUser->id)->lockForUpdate()->firstOrFail();
            $amountPaise = $this->allocateAmount($lockedApiUser->user_id, $requestedAmountPaise);

            return Order::create([
                'user_id' => $lockedApiUser->user_id,
                'order_id' => $this->generateOrderId(),
                'public_token' => 'pay_' . Str::random(48),
                'upi_id' => $lockedApiUser->fampay_upi,
                'amount' => $amountPaise,
                'status' => OrderStatus::PENDING->value,
                'redirect_url' => $redirectUrl,
                'slug' => $slug,
                'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
            ]);
        });
    }

    public function expireIfNeeded(Order $order): Order
    {
        if ($order->status === OrderStatus::PENDING->value && $order->expires_at?->isPast()) {
            $order->forceFill(['status' => OrderStatus::EXPIRED->value])->save();
        }

        return $order->refresh();
    }

    public function createPublicPaymentUrl(Order $order): string
    {
        return url('/pay/' . $order->public_token);
    }

    public function createUpiUrl(Order $order): string
    {
        $amountRupees = number_format($order->amount / 100, 2, '.', '');
        return 'upi://pay?pa=' . rawurlencode($order->upi_id)
            . '&pn=' . rawurlencode('FamPay Merchant')
            . '&tr=' . rawurlencode($order->order_id)
            . '&am=' . $amountRupees;
    }

    private function allocateAmount(int $userId, int $requestedAmountPaise): int
    {
        for ($offset = 0; $offset <= self::MAX_DYNAMIC_PAISE; $offset++) {
            $candidate = $requestedAmountPaise + $offset;

            $exists = Order::query()
                ->where('user_id', $userId)
                ->where('status', OrderStatus::PENDING->value)
                ->where('amount', $candidate)
                ->where(function ($query) {
                    $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->exists();

            if (!$exists) {
                return $candidate;
            }
        }

        throw new RuntimeException('No unique payment amount is currently available. Please try again shortly.');
    }

    private function generateOrderId(): string
    {
        do {
            $id = 'FAMPAY' . now()->format('YmdHis') . strtoupper(Str::random(6));
        } while (Order::where('order_id', $id)->exists());

        return $id;
    }
}
