<?php

namespace Tests\Feature\Payments;

use App\Models\ApiUser;
use App\Models\Order;
use App\Models\PaymentLink;
use App\Models\PaymentLinkEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase8RedirectAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_link_view_and_checkout_are_recorded_without_raw_ip(): void
    {
        $user = User::factory()->create();
        ApiUser::create([
            'user_id' => $user->id,
            'api_key' => 'FAM_LIVE_phase8',
            'gmail_user' => 'merchant@example.com',
            'gmail_pass' => 'encrypted-test',
            'fampay_upi' => 'merchant@upi',
            'status' => 'active',
        ]);

        $link = PaymentLink::create([
            'user_id' => $user->id,
            'slug' => 'pay_phase8analytics',
            'amount' => '100.00',
            'status' => 'active',
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->get('/pay/' . $link->slug)
            ->assertRedirect();

        $this->assertDatabaseHas('payment_link_events', [
            'payment_link_id' => $link->id,
            'event_type' => PaymentLinkEvent::VIEW,
        ]);
        $this->assertDatabaseHas('payment_link_events', [
            'payment_link_id' => $link->id,
            'event_type' => PaymentLinkEvent::CHECKOUT_STARTED,
        ]);

        $raw = PaymentLinkEvent::firstOrFail();
        $this->assertNotSame('203.0.113.10', $raw->visitor_hash);
        $this->assertSame(64, strlen((string) $raw->visitor_hash));
    }

    public function test_only_successful_orders_can_trigger_a_tracked_redirect(): void
    {
        $user = User::factory()->create();
        $link = PaymentLink::create([
            'user_id' => $user->id,
            'slug' => 'pay_phase8redirect',
            'amount' => '25.00',
            'status' => 'active',
            'redirect_url' => 'https://merchant.example/success',
        ]);

        $pending = Order::create([
            'user_id' => $user->id,
            'order_id' => 'FAMPAYPHASE8PENDING',
            'public_token' => 'pay_' . str_repeat('p', 48),
            'upi_id' => 'merchant@upi',
            'amount' => 2500,
            'status' => 'pending',
            'slug' => $link->slug,
            'redirect_url' => $link->redirect_url,
            'expires_at' => now()->addMinutes(5),
        ]);

        $this->get('/redirect/' . $pending->public_token)->assertStatus(410);
        $this->assertDatabaseMissing('payment_link_events', ['event_type' => PaymentLinkEvent::REDIRECT]);

        $success = Order::create([
            'user_id' => $user->id,
            'order_id' => 'FAMPAYPHASE8SUCCESS',
            'public_token' => 'pay_' . str_repeat('s', 48),
            'upi_id' => 'merchant@upi',
            'amount' => 2500,
            'status' => 'success',
            'slug' => $link->slug,
            'redirect_url' => $link->redirect_url,
            'expires_at' => now()->addMinutes(5),
        ]);

        $this->get('/redirect/' . $success->public_token)
            ->assertRedirect($link->redirect_url);

        $this->assertDatabaseHas('payment_link_events', [
            'payment_link_id' => $link->id,
            'order_id' => $success->id,
            'event_type' => PaymentLinkEvent::REDIRECT,
        ]);
    }

    public function test_payment_links_remain_reusable_after_success(): void
    {
        $user = User::factory()->create();
        $link = PaymentLink::create([
            'user_id' => $user->id,
            'slug' => 'pay_phase8reusable',
            'amount' => '10.00',
            'status' => 'active',
        ]);

        Order::create([
            'user_id' => $user->id,
            'order_id' => 'FAMPAYPHASE8PAID',
            'public_token' => 'pay_' . str_repeat('x', 48),
            'upi_id' => 'merchant@upi',
            'amount' => 1000,
            'status' => 'success',
            'slug' => $link->slug,
            'expires_at' => now()->addMinutes(5),
        ]);

        $link->refresh();
        $this->assertSame('active', $link->status);
        $this->assertTrue($link->isActive());
    }
}
