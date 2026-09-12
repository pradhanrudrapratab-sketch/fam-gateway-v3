<?php

namespace App\Http\Controllers;

use App\Models\ApiUser;
use App\Models\Order;
use App\Models\PaymentLink;
use App\Services\Payment\OrderService;
use App\Services\PaymentLinkAnalyticsService;
use Illuminate\Http\Request;

class PaymentPageController extends Controller
{
    public function show(Request $request, string $identifier, OrderService $orders, PaymentLinkAnalyticsService $analytics)
    {
        $paymentLink = PaymentLink::where('slug', $identifier)->first();

        if ($paymentLink) {
            if (!$paymentLink->isActive()) {
                abort(410, 'This payment link is no longer active.');
            }

            $apiUser = ApiUser::where('user_id', $paymentLink->user_id)->first();
            if (!$apiUser || !$apiUser->fampay_upi || $apiUser->status !== 'active' || ($apiUser->expires_at && $apiUser->expires_at->isPast())) {
                abort(404, 'Payment configuration is unavailable.');
            }

            $analytics->record($paymentLink, PaymentLinkAnalyticsService::VIEW, $request);

            $order = $orders->createForPaymentLink(
                $apiUser,
                (int) round(((float) $paymentLink->amount) * 100),
                $paymentLink->redirect_url,
                $paymentLink->slug,
            );

            $analytics->record($paymentLink, PaymentLinkAnalyticsService::CHECKOUT_STARTED, $request, $order);

            return redirect()->route('pay.show', $order->public_token);
        }

        $order = Order::where('public_token', $identifier)->first();

        if (!$order) {
            abort(404);
        }

        $orders->expireIfNeeded($order);

        $amountRupees = number_format($order->amount / 100, 2, '.', '');
        $qrUrl = url('/api/qr?data=' . urlencode($orders->createUpiUrl($order)));

        return view('pay', compact('order', 'amountRupees', 'qrUrl'));
    }
}
