<?php

namespace Tests\Feature\Membership;

use App\Enums\SubscriptionStatus;
use App\Models\User;
use App\Services\Membership\MembershipService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_user_receives_a_ten_day_trial_when_membership_is_initialized(): void
    {
        $user = User::factory()->create();
        $membership = app(MembershipService::class);

        $membership->initializeTrial($user);
        $user->refresh();

        $this->assertSame(SubscriptionStatus::TRIAL->value, $user->premium_status);
        $this->assertTrue($user->trial_started_at->equalTo($user->created_at) || $user->trial_started_at->greaterThanOrEqualTo($user->created_at));
        $this->assertTrue($user->trial_expires_at->equalTo($user->trial_started_at->copy()->addDays(10)));
        $this->assertTrue($membership->hasGatewayAccess($user));
    }

    public function test_trial_is_not_reset_when_initialized_again(): void
    {
        $user = User::factory()->create();
        $membership = app(MembershipService::class);

        $membership->initializeTrial($user);
        $firstStartedAt = $user->refresh()->trial_started_at->copy();
        $firstExpiresAt = $user->trial_expires_at->copy();

        $membership->initializeTrial($user);
        $user->refresh();

        $this->assertTrue($user->trial_started_at->equalTo($firstStartedAt));
        $this->assertTrue($user->trial_expires_at->equalTo($firstExpiresAt));
    }

    public function test_expired_trial_does_not_grant_gateway_access(): void
    {
        $user = User::factory()->create([
            'trial_started_at' => now()->subDays(11),
            'trial_expires_at' => now()->subDay(),
            'premium_status' => SubscriptionStatus::TRIAL->value,
            'account_status' => 'active',
        ]);

        $membership = app(MembershipService::class);

        $this->assertFalse($membership->hasGatewayAccess($user));
        $this->assertSame(SubscriptionStatus::EXPIRED, $membership->syncStatus($user));
    }

    public function test_active_premium_grants_access_and_expired_premium_does_not(): void
    {
        $membership = app(MembershipService::class);

        $active = User::factory()->create([
            'premium_status' => SubscriptionStatus::ACTIVE->value,
            'premium_started_at' => now()->subDays(2),
            'premium_expires_at' => now()->addDays(28),
            'account_status' => 'active',
        ]);

        $this->assertTrue($membership->hasGatewayAccess($active));
        $this->assertSame(28, $membership->daysRemaining($active));

        $expired = User::factory()->create([
            'premium_status' => SubscriptionStatus::ACTIVE->value,
            'premium_started_at' => now()->subDays(31),
            'premium_expires_at' => now()->subDay(),
            'account_status' => 'active',
        ]);

        $this->assertFalse($membership->hasGatewayAccess($expired));
    }

    public function test_premium_activation_renews_from_existing_future_expiry(): void
    {
        $membership = app(MembershipService::class);
        $existingExpiry = now()->addDays(10);
        $user = User::factory()->create([
            'premium_status' => SubscriptionStatus::ACTIVE->value,
            'premium_started_at' => now()->subDays(20),
            'premium_expires_at' => $existingExpiry,
            'account_status' => 'active',
        ]);

        $membership->activatePremium($user, now());
        $user->refresh();

        $this->assertTrue($user->premium_expires_at->equalTo($existingExpiry->copy()->addDays(30)));
        $this->assertSame(SubscriptionStatus::ACTIVE->value, $user->premium_status);
    }

    public function test_admin_bypasses_membership(): void
    {
        $user = User::factory()->create([
            'is_admin' => true,
            'account_status' => 'suspended',
        ]);

        $this->assertTrue(app(MembershipService::class)->hasGatewayAccess($user));
        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    public function test_expired_member_is_redirected_to_subscription(): void
    {
        $user = User::factory()->create([
            'trial_started_at' => now()->subDays(11),
            'trial_expires_at' => now()->subDay(),
            'premium_status' => SubscriptionStatus::EXPIRED->value,
            'account_status' => 'active',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('subscription'));
        $response = $this->actingAs($user)->get('/subscription');
        $response->assertOk();
        $response->assertSee('Gateway access is locked');
    }

    public function test_inactive_account_is_locked_even_with_future_premium(): void
    {
        $user = User::factory()->create([
            'premium_status' => SubscriptionStatus::ACTIVE->value,
            'premium_started_at' => now(),
            'premium_expires_at' => now()->addDays(30),
            'account_status' => 'suspended',
        ]);

        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('subscription'));
    }
}
