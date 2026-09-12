<?php

namespace Tests\Feature\Payments;

use App\Enums\OrderStatus;
use App\Models\ApiUser;
use App\Models\Order;
use App\Models\User;
use App\Services\Payment\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderEngineTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_order_uses_integer_paise_and_ten_minute_expiry(): void
    {
        $user = User::factory()->create();
        $apiUser = ApiUser::create([
            'user_id' => $user->id,
            'fampay_upi' => 'merchant@upi',
            'status' => 'active',
            'expires_at' => now()->addDays(30),
        ]);

        $order = app(OrderService::class)->createForApiUser($apiUser, 10000);

        $this->assertSame(10000, (int) $order->amount);
        $this->assertSame(OrderStatus::PENDING->value, $order->status);
        $this->assertNotSame($order->order_id, $order->public_token);
        $this->assertStringStartsWith('pay_', $order->public_token);
        $this->assertTrue($order->expires_at->equalTo($order->created_at->copy()->addMinutes(10)));
    }

    public function test_expired_pending_order_becomes_expired(): void
    {
        $order = Order::create([
            'user_id' => User::factory()->create()->id,
            'order_id' => 'FAMPAYTESTEXPIRED',
            'public_token' => 'pay_' . str_repeat('a', 48),
            'upi_id' => 'merchant@upi',
            'amount' => 10000,
            'status' => OrderStatus::PENDING->value,
            'expires_at' => now()->subSecond(),
        ]);

        app(OrderService::class)->expireIfNeeded($order);

        $this->assertSame(OrderStatus::EXPIRED->value, $order->refresh()->status);
    }

    public function test_public_status_endpoint_does_not_require_merchant_api_key(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'order_id' => 'FAMPAYPUBLICTEST',
            'public_token' => 'pay_' . str_repeat('b', 48),
            'upi_id' => 'merchant@upi',
            'amount' => 12500,
            'status' => OrderStatus::PENDING->value,
            'expires_at' => now()->addMinutes(10),
        ]);

        $this->getJson('/api/v1/public/orders/' . $order->public_token . '/status')
            ->assertOk()
            ->assertJsonPath('status', 'pending')
            ->assertJsonPath('amount', 12500);
    }

    public function test_verify_cannot_access_another_merchants_order(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $apiUser = ApiUser::create([
            'user_id' => $other->id,
            'api_key' => 'FAM_LIVE_sk_' . str_repeat('x', 32),
            'status' => 'active',
            'expires_at' => now()->addDays(30),
        ]);

        $order = Order::create([
            'user_id' => $owner->id,
            'order_id' => 'FAMPAYISOLATION',
            'public_token' => 'pay_' . str_repeat('c', 48),
            'upi_id' => 'merchant@upi',
            'amount' => 10000,
            'status' => OrderStatus::PENDING->value,
            'expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $apiUser->api_key)
            ->getJson('/api/v1/verify/' . $order->order_id);

        $response->assertNotFound();
    }
}
