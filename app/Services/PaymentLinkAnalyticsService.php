<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentLink;
use App\Models\PaymentLinkEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentLinkAnalyticsService
{
    public const VIEW = 'view';
    public const CHECKOUT_STARTED = 'checkout_started';
    public const PAYMENT_SUCCESS = 'payment_success';
    public const REDIRECT = 'redirect';

    public function record(
        PaymentLink $link,
        string $eventType,
        Request $request,
        ?Order $order = null,
    ): PaymentLinkEvent {
        return PaymentLinkEvent::create([
            'payment_link_id' => $link->id,
            'user_id' => $link->user_id,
            'order_id' => $order?->id,
            'event_type' => $eventType,
            'visitor_hash' => $this->hashValue($request->ip()),
            'user_agent_hash' => $this->hashValue($request->userAgent()),
            'referer' => $this->safeReferer($request->headers->get('referer')),
        ]);
    }

    public function recordForOrder(Order $order, string $eventType, Request $request): ?PaymentLinkEvent
    {
        if (!$order->slug) {
            return null;
        }

        $link = PaymentLink::where('slug', $order->slug)->first();
        if (!$link) {
            return null;
        }

        return $this->record($link, $eventType, $request, $order);
    }

    public function summary(?int $days = 30): array
    {
        $since = now()->subDays($days ?? 30);
        $base = PaymentLinkEvent::where('created_at', '>=', $since);

        $views = (clone $base)->where('event_type', self::VIEW)->count();
        $checkouts = (clone $base)->where('event_type', self::CHECKOUT_STARTED)->count();
        $successes = (clone $base)->where('event_type', self::PAYMENT_SUCCESS)->count();
        $redirects = (clone $base)->where('event_type', self::REDIRECT)->count();

        return compact('views', 'checkouts', 'successes', 'redirects');
    }

    private function hashValue(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        return hash_hmac('sha256', $value, (string) config('app.key'));
    }

    private function safeReferer(?string $referer): ?string
    {
        if (!$referer) {
            return null;
        }

        return mb_substr($referer, 0, 2048);
    }
}
