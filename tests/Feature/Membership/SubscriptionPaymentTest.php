<?php

namespace Tests\Feature\Membership;

use App\Enums\SubscriptionPaymentStatus;
use App\Enums\SubscriptionStatus;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Services\Subscription\SubscriptionPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_a_299_subscription_payment(): void
    {
        config(['famgateway.subscription.upi_id' => 'admin@upi']);

        $user = User::factory()->create();

        $payment = app(SubscriptionPaymentService::class)->create($user);

        $this->assertSame($user->id, $payment->user_id);
        $this->assertSame(29900, $payment->amount);
        $this->assertSame(SubscriptionPaymentStatus::PENDING->value, $payment->status);
        $this->assertStringStartsWith('FAMSUB', $payment->payment_id);
        $this->assertStringStartsWith('sub_', $payment->public_token);
        $this->assertStringContainsString('admin%40upi', app(SubscriptionPaymentService::class)->upiUrl($payment));
    }

    public function test_admin_cannot_create_subscription_payment(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->expectException(\RuntimeException::class);
        app(SubscriptionPaymentService::class)->create($admin);
    }

    public function test_expired_subscription_payment_is_marked_expired(): void
    {
        $user = User::factory()->create();
        $payment = SubscriptionPayment::create([
            'user_id' => $user->id,
            'payment_id' => 'FAMSUBTESTEXPIRED',
            'public_token' => 'sub_test_expired',
            'amount' => 29900,
            'status' => SubscriptionPaymentStatus::PENDING->value,
            'expires_at' => now()->subMinute(),
        ]);

        app(SubscriptionPaymentService::class)->expirePendingForUser($user);

        $this->assertSame(SubscriptionPaymentStatus::EXPIRED->value, $payment->fresh()->status);
    }

    public function test_subscription_page_can_start_a_payment(): void
    {
        config(['famgateway.subscription.upi_id' => 'admin@upi']);

        $user = User::factory()->create([
            'premium_status' => SubscriptionStatus::EXPIRED->value,
        ]);

        $this->actingAs($user)
            ->post(route('subscription.create'))
            ->assertRedirect(route('subscription'));

        $this->assertDatabaseHas('subscription_payments', [
            'user_id' => $user->id,
            'amount' => 29900,
            'status' => SubscriptionPaymentStatus::PENDING->value,
        ]);
    }

    public function test_user_cannot_verify_another_users_payment(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $payment = SubscriptionPayment::create([
            'user_id' => $other->id,
            'payment_id' => 'FAMSUBTESTOWNER',
            'public_token' => 'sub_test_owner',
            'amount' => 29900,
            'status' => SubscriptionPaymentStatus::PENDING->value,
            'expires_at' => now()->addMinutes(10),
        ]);

        $this->actingAs($user)
            ->post(route('subscription.verify'), ['payment_id' => $payment->id])
            ->assertForbidden();
    }
}
