<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\ApiUser;
use App\Models\Order;
use App\Services\ImapVerificationService;
use App\Services\Payment\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class PaymentController extends Controller
{
    public function createOrder(Request $request, OrderService $orders)
    {
        /** @var ApiUser $apiUser */
        $apiUser = $request->attributes->get('api_user');

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:100'],
            'currency' => ['nullable', 'string', 'in:INR'],
            'receipt' => ['nullable', 'string', 'max:40'],
            'redirect_url' => ['nullable', 'url:http,https', 'max:2048'],
        ]);

        try {
            $order = $orders->createForApiUser(
                $apiUser,
                (int) $validated['amount'],
                $validated['redirect_url'] ?? null,
                $validated['receipt'] ?? null,
            );
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 409);
        }

        $upiUrl = $orders->createUpiUrl($order);
        $qrUrl = url('/api/qr?data=' . urlencode($upiUrl));

        return response()->json([
            'id' => $order->order_id,
            'entity' => 'order',
            'amount' => (int) $order->amount,
            'currency' => 'INR',
            'receipt' => $validated['receipt'] ?? null,
            'status' => OrderStatus::PENDING->value,
            'payment_url' => $orders->createPublicPaymentUrl($order),
            'payment_link' => $upiUrl,
            'qr_url' => $qrUrl,
            'expires_at' => $order->expires_at?->toIso8601String(),
            'created_at' => $order->created_at->timestamp,
        ], 201);
    }

    public function verifyOrder(Request $request, string $order_id, ImapVerificationService $imapService, OrderService $orders)
    {
        /** @var ApiUser $apiUser */
        $apiUser = $request->attributes->get('api_user');

        $order = Order::where('order_id', $order_id)
            ->where('user_id', $apiUser->user_id)
            ->first();

        if (!$order) {
            return response()->json(['status' => 'error', 'message' => 'Invalid order_id'], 404);
        }

        $orders->expireIfNeeded($order);

        if ($order->status === OrderStatus::SUCCESS->value) {
            return $this->successResponse($order);
        }

        if ($order->status !== OrderStatus::PENDING->value) {
            return response()->json(['status' => 'error', 'message' => 'Order expired.'], 410);
        }

        // Atomic cache-add prevents a burst of browser polls from opening
        // concurrent Gmail connections for the same merchant.
        $lockKey = 'imap_sync_lock_' . $apiUser->user_id;

        if (Cache::add($lockKey, true, 10)) {
            $imapService->verifyPayments($apiUser);
            $order->refresh();
            $orders->expireIfNeeded($order);

            if ($order->status === OrderStatus::SUCCESS->value) {
                return $this->successResponse($order);
            }
        }

        return response()->json([
            'status' => $order->status === OrderStatus::EXPIRED->value ? 'error' : 'pending',
            'message' => $order->status === OrderStatus::EXPIRED->value ? 'Order expired.' : 'Waiting for payment...',
            'expires_at' => $order->expires_at?->toIso8601String(),
        ], $order->status === OrderStatus::EXPIRED->value ? 410 : 200);
    }

    public function publicStatus(string $public_token, OrderService $orders)
    {
        $order = Order::where('public_token', $public_token)->first();

        if (!$order) {
            return response()->json(['status' => 'error', 'message' => 'Payment session not found.'], 404);
        }

        $orders->expireIfNeeded($order);

        return response()->json([
            'status' => $order->status,
            'amount' => (int) $order->amount,
            'expires_at' => $order->expires_at?->toIso8601String(),
        ])->header('Cache-Control', 'no-store');
    }

    private function successResponse(Order $order)
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                'order_id' => $order->order_id,
                'amount' => (int) $order->amount,
                'transaction_id' => $order->transaction_id,
                'utr' => $order->utr,
                'sender_name' => $order->sender_name,
                'payment_time_ist' => $order->payment_time,
            ],
        ]);
    }
}
