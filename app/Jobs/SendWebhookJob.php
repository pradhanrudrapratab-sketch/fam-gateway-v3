<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\Webhook;
use App\Models\WebhookLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class SendWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public Webhook $webhook,
        public Order $order,
        public ?string $eventId = null,
    ) {
        $this->eventId ??= $order->webhook_event_id ?: (string) Str::uuid();
    }

    public function backoff(): array
    {
        // Retry delays between attempts: 30 seconds, then 2 minutes.
        return [30, 120];
    }

    public function handle(): void
    {
        $webhook = Webhook::query()->find($this->webhook->id);
        $order = Order::query()->whereKey($this->order->id)->first();

        if (!$webhook || !$order || !$webhook->is_active) {
            return;
        }

        // An order's event id is stable across all webhook retries/endpoints.
        $eventId = $order->webhook_event_id ?: $this->eventId;

        // A successfully delivered logical event must never be sent again merely
        // because the same job was accidentally dispatched twice. Failed events
        // remain retryable and retain the same event ID.
        $existingLog = WebhookLog::query()
            ->where('webhook_id', $webhook->id)
            ->where('event_id', $eventId)
            ->first();
        if ($existingLog?->status === 'success') {
            return;
        }
        if (!$order->webhook_event_id) {
            $order->forceFill(['webhook_event_id' => $eventId])->save();
        }

        $payload = [
            'id' => $eventId,
            'event' => 'payment.success',
            'created_at' => now()->toIso8601String(),
            'order' => [
                'id' => $order->order_id,
                'amount' => (int) $order->amount,
                'status' => $order->status,
                'transaction_id' => $order->transaction_id,
                'utr' => $order->utr,
                'sender_name' => $order->sender_name,
                'created_at' => $order->created_at->toIso8601String(),
                'payment_time' => $order->payment_time,
            ],
        ];

        // Sign exactly the bytes sent on the wire. This makes merchant-side
        // HMAC verification deterministic.
        $payloadJson = json_encode(
            $payload,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
        $signature = hash_hmac('sha256', $payloadJson, $webhook->secret);

        $attempt = $this->attempts();

        // One event is one logical delivery. Retries update the same log row,
        // so operators do not see a fake new event for each attempt.
        $log = WebhookLog::query()->firstOrCreate(
            ['webhook_id' => $webhook->id, 'event_id' => $eventId],
            [
                'order_id' => $order->order_id,
                'attempt' => $attempt,
                'payload' => $payload,
                'status' => 'pending',
            ]
        );

        $log->forceFill([
            'order_id' => $order->order_id,
            'attempt' => $attempt,
            'payload' => $payload,
            'status' => 'pending',
            'response_code' => null,
            'response_body' => null,
            'delivered_at' => null,
        ])->save();

        try {
            $response = Http::withHeaders([
                'X-FamAPI-Signature' => $signature,
                'X-FamAPI-Event-ID' => $eventId,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])
                ->withBody($payloadJson, 'application/json')
                ->timeout(10)
                ->post($webhook->url);

            $success = $response->successful();

            $log->forceFill([
                'response_code' => $response->status(),
                'response_body' => mb_substr($response->body(), 0, 10000) ?: null,
                'status' => $success ? 'success' : 'failed',
                'delivered_at' => $success ? now() : null,
            ])->save();

            // Retry transient server failures and gateway/network failures.
            // 4xx responses are recorded as failed but are not retried by this job.
            if ($response->serverError()) {
                throw new WebhookDeliveryException(
                    "Webhook returned HTTP {$response->status()}."
                );
            }
        } catch (Throwable $e) {
            $log->forceFill([
                'attempt' => $attempt,
                'response_code' => null,
                'response_body' => mb_substr($e->getMessage(), 0, 10000),
                'status' => 'failed',
            ])->save();

            throw $e;
        }
    }
}

class WebhookDeliveryException extends \RuntimeException {}
