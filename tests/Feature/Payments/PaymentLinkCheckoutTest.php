<?php

namespace Tests\Feature\Payments;

use App\Models\ApiUser;
use App\Models\Order;
use App\Models\PaymentLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentLinkCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_payment_link_creates_a_fresh_ten_minute_order(): void
    {
        $user = User::factory()->create();
        $apiUser = ApiUser::create([
            'user_id' => $user->id,
            'api_key' => 'FAM_LIVE_sk_test',
            'gmail_user' => 'merchant@example.com',
            'gmail_pass' => 'encrypted-test',
            'fampay_upi' => 'merchant@upi',
            'status' => 'active',
        ]);

        $link = PaymentLink::create([
            'user_id' => $user->id,
            'slug' => 'pay_testphase7',
            'amount' => '149.00',
            'status' => 'active',
        ]);

        $response = $this->get('/pay/' . $link->slug);
        $response->assertRedirect();
        $order = Order::latest('id')->firstOrFail();

        $this->assertSame($user->id, $order->user_id);
        $this->assertSame(14900, (int) $order->amount);
        $this->assertSame('pending', $order->status);
        $this->assertNotNull($order->public_token);
        $this->assertEqualsWithDelta(now()->addMinutes(10)->timestamp, $order->expires_at->timestamp, 3);
        $this->assertSame($link->slug, $order->slug);
    }

    public function test_disabled_payment_link_cannot_create_a_new_order(): void
    {
        $user = User::factory()->create();
        PaymentLink::create([
            'user_id' => $user->id,
            'slug' => 'pay_disabledphase7',
            'amount' => '50.00',
            'status' => 'disabled',
        ]);

        $this->get('/pay/pay_disabledphase7')->assertStatus(410);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_public_checkout_status_does_not_expose_utr_or_internal_order_id(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'order_id' => 'FAMPAYINTERNALPHASE7',
            'public_token' => 'pay_' . str_repeat('z', 48),
            'upi_id' => 'merchant@upi',
            'amount' => 5001,
            'status' => 'success',
            'utr' => '999999999999',
            'transaction_id' => 'TXN_SECRET',
            'expires_at' => now()->addMinutes(5),
        ]);

        $response = $this->getJson('/api/v1/public/orders/' . $order->public_token . '/status');
        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('amount', 5001)
            ->assertJsonMissing(['order_id' => 'FAMPAYINTERNALPHASE7'])
            ->assertJsonMissing(['utr' => '999999999999'])
            ->assertJsonMissing(['transaction_id' => 'TXN_SECRET']);
    }
}
