<?php

namespace Tests\Feature\Security;

use App\Models\ApiUser;
use App\Models\Order;
use App\Models\User;
use App\Models\Webhook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class Phase12SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_api_keys_are_stored_as_sha256_digests_and_not_plaintext(): void
    {
        $user = User::factory()->create();
        $plain = 'FAM_LIVE_sk_' . str_repeat('A', 32);

        $apiUser = ApiUser::create([
            'user_id' => $user->id,
            'api_key' => hash('sha256', $plain),
            'api_key_last4' => substr($plain, -4),
            'gmail_user' => 'merchant@example.com',
            'gmail_pass' => 'secret',
        ]);

        $stored = DB::table('api_users')->whereKey($apiUser->id)->value('api_key');

        $this->assertSame(hash('sha256', $plain), $stored);
        $this->assertNotSame($plain, $stored);
        $this->assertSame(substr($plain, -4), $apiUser->fresh()->api_key_last4);
    }

    public function test_public_payment_page_does_not_accept_predictable_order_id(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'order_id' => 'FAMPAY-PREDICTABLE-TEST',
            'public_token' => 'pay_' . str_repeat('q', 48),
            'upi_id' => 'merchant@upi',
            'amount' => 10000,
            'status' => 'pending',
            'expires_at' => now()->addMinutes(10),
        ]);

        $this->get('/pay/' . $order->order_id)->assertNotFound();
        $this->get('/pay/' . $order->public_token)->assertOk();
    }

    public function test_webhook_secret_is_encrypted_and_not_rendered_from_persistent_model(): void
    {
        $user = User::factory()->create();
        $secret = 'whsec_' . str_repeat('s', 48);
        $webhook = Webhook::create([
            'user_id' => $user->id,
            'url' => 'https://merchant.example/webhook',
            'secret' => $secret,
            'is_active' => true,
        ]);

        $stored = DB::table('webhooks')->whereKey($webhook->id)->value('secret');
        $this->assertNotSame($secret, $stored);
        $this->assertSame($secret, $webhook->fresh()->secret);

        $this->actingAs($user)
            ->get(route('webhooks'))
            ->assertOk()
            ->assertDontSee($secret);
    }

    public function test_production_webhook_requires_https_and_rejects_private_ip_targets(): void
    {
        $user = User::factory()->create();
        Config::set('app.env', 'production');

        $this->actingAs($user)
            ->post(route('webhooks.store'), ['url' => 'http://merchant.example/webhook'])
            ->assertSessionHasErrors('url');

        $this->actingAs($user)
            ->post(route('webhooks.store'), ['url' => 'https://127.0.0.1/webhook'])
            ->assertSessionHasErrors('url');
    }

    public function test_webhook_creation_flashes_the_secret_once_without_persisting_plaintext(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('webhooks.store'), ['url' => 'https://merchant.example/webhook']);

        $response->assertSessionHas('new_webhook_secret');
        $webhook = Webhook::where('user_id', $user->id)->firstOrFail();
        $stored = DB::table('webhooks')->whereKey($webhook->id)->value('secret');

        $this->assertNotSame($response->getSession()->get('new_webhook_secret'), $stored);
        $this->assertStringStartsWith('whsec_', $webhook->secret);
    }

}
