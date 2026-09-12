<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\PaymentLinkAnalyticsService;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function __invoke(Request $request, string $publicToken, PaymentLinkAnalyticsService $analytics)
    {
        $order = Order::where('public_token', $publicToken)->first();

        if (!$order || !$order->redirect_url) {
            abort(404);
        }

        $scheme = parse_url($order->redirect_url, PHP_URL_SCHEME);
        if (!in_array(strtolower((string) $scheme), ['http', 'https'], true)) {
            abort(400, 'Invalid redirect URL.');
        }

        if ($order->status !== OrderStatus::SUCCESS->value) {
            abort(410, 'Payment has not been completed.');
        }

        if ($order->slug) {
            $analytics->recordForOrder($order, PaymentLinkAnalyticsService::REDIRECT, $request);
        }

        return redirect()->away($order->redirect_url);
    }
}
