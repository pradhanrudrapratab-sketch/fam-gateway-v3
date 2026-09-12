<?php

namespace Tests\Feature\Payments;

use App\Jobs\SendWebhookJob;
use App\Models\ApiUser;
use App\Models\Order;
use App\Models\User;
use App\Models\Webhook;
use App\Models\WebhookLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebhookDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_webhook_secret_is_encrypted_at_rest(): void
    {
        $user = User::factory()->create();

        $webhook = Webhook::create([
            'user_id' => $user->id,
            'url' => 'https://merchant.example/webhook',
            'secret' => 'whsec_test_secret',
            'is_active' => true,
        ]);

        $stored = \Illuminate\Support\Facades\DB::table('webhooks')
            ->whereKey($webhook->id)
            ->value('secret');

        $this->assertNotSame('whsec_test_secret', $stored);
        $this->assertSame('whsec_test_secret', $webhook->fresh()->secret);
    }

    public function test_webhook_sends_raw_body_with_matching_hmac_and_event_id(): void
    {
        Http::fake(function ($request) {
            $expected = hash_hmac('sha256', $request->body(), 'whsec_test_secret');

            return Http::response(
                hash_equals($expected, (string) $request->header('X-FamAPI-Signature')[0]) ? 'ok' : 'bad',
                hash_equals($expected, (string) $request->header('X-FamAPI-Signature')[0]) ? 200 : 401
            );
        });

        $user = User::factory()->create();
        $webhook = Webhook::create([
            'user_id' => $user->id,
            'url' => 'https://merchant.example/webhook',
            'secret' => 'whsec_test_secret',
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_id' => 'FAMPAYWEBHOOKTEST',
            'public_token' => 'pay_' . str_repeat('d', 48),
            'upi_id' => 'merchant@upi',
            'amount' => 10001,
            'status' => 'success',
            'utr' => '123456789012',
            'transaction_id' => 'TXN123456',
            'sender_name' => 'Test User',
            'payment_time' => now()->format('d-m-Y H:i:s'),
            'webhook_event_id' => 'evt_test_123',
            'expires_at' => now()->addMinutes(10),
        ]);

        (new SendWebhookJob($webhook, $order, 'evt_test_123'))->handle();

        Http::assertSent(function ($request) {
            return $request->header('X-FamAPI-Event-ID')[0] === 'evt_test_123'
                && str_contains($request->body(), '"payment.success"');
        });

        $log = WebhookLog::where('webhook_id', $webhook->id)
            ->where('event_id', 'evt_test_123')
            ->firstOrFail();

        $this->assertSame('success', $log->status);
        $this->assertSame(1, $log->attempt);
    }

    public function test_same_webhook_event_is_not_created_as_a_second_log_row_on_retry(): void
    {
        Http::fakeSequence()
            ->pushStatus(500)
            ->pushStatus(200);

        $user = User::factory()->create();
        $webhook = Webhook::create([
            'user_id' => $user->id,
            'url' => 'https://merchant.example/webhook',
            'secret' => 'whsec_test_secret',
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_id' => 'FAMPAYRETRYTEST',
            'public_token' => 'pay_' . str_repeat('e', 48),
            'upi_id' => 'merchant@upi',
            'amount' => 10002,
            'status' => 'success',
            'webhook_event_id' => 'evt_retry_123',
            'expires_at' => now()->addMinutes(10),
        ]);

        try {
            (new SendWebhookJob($webhook, $order, 'evt_retry_123'))->handle();
        } catch (\Throwable) {
            // First 5xx is intentionally retriable.
        }

        (new SendWebhookJob($webhook, $order, 'evt_retry_123'))->handle();

        $this->assertSame(
            1,
            WebhookLog::where('webhook_id', $webhook->id)
                ->where('event_id', 'evt_retry_123')
                ->count()
        );

        $this->assertSame(
            'success',
            WebhookLog::where('webhook_id', $webhook->id)
                ->where('event_id', 'evt_retry_123')
                ->value('status')
        );
    }
}
