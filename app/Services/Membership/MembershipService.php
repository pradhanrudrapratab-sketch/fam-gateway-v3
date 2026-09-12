<?php

namespace App\Services\Membership;

use App\Enums\SubscriptionStatus;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class MembershipService
{
    public const TRIAL_DAYS = 10;
    public const PREMIUM_DAYS = 30;
    public const PREMIUM_PRICE_PAISE = 29900;

    /**
     * Initialize the 10-day trial for a user exactly once.
     */
    public function initializeTrial(User $user, ?CarbonInterface $startedAt = null): User
    {
        if ($user->trial_started_at || $user->trial_expires_at || $user->premium_started_at || $user->premium_expires_at) {
            return $user;
        }

        $startedAt = $startedAt ?: now();

        $user->forceFill([
            'trial_started_at' => $startedAt,
            'trial_expires_at' => $startedAt->copy()->addDays(self::TRIAL_DAYS),
            'premium_status' => SubscriptionStatus::TRIAL->value,
            'account_status' => $user->account_status ?: 'active',
        ])->save();

        return $user;
    }

    /**
     * Normalize a user's membership status without granting access based on stale cache state.
     */
    public function syncStatus(User $user): SubscriptionStatus
    {
        if ($user->is_admin) {
            return $this->status($user);
        }

        $now = now();

        if ($user->premium_expires_at && $user->premium_expires_at->isFuture()) {
            $status = SubscriptionStatus::ACTIVE;
        } elseif ($user->premium_started_at || $user->premium_expires_at) {
            $status = SubscriptionStatus::EXPIRED;
        } elseif ($user->trial_expires_at && $user->trial_expires_at->isFuture()) {
            $status = SubscriptionStatus::TRIAL;
        } elseif ($user->trial_started_at || $user->trial_expires_at) {
            $status = SubscriptionStatus::EXPIRED;
        } else {
            $this->initializeTrial($user, $now);
            $status = SubscriptionStatus::TRIAL;
        }

        if ($user->premium_status !== $status->value) {
            $user->forceFill(['premium_status' => $status->value])->save();
        }

        return $status;
    }

    public function status(User $user): SubscriptionStatus
    {
        return SubscriptionStatus::tryFrom((string) $user->premium_status)
            ?? SubscriptionStatus::EXPIRED;
    }

    public function isTrialActive(User $user): bool
    {
        return !$user->is_admin
            && $user->trial_expires_at?->isFuture() === true
            && !$this->isPremiumActive($user);
    }

    public function isPremiumActive(User $user): bool
    {
        return $user->premium_expires_at?->isFuture() === true;
    }

    public function isAdminBypass(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    public function hasGatewayAccess(User $user): bool
    {
        if ($user->is_admin) {
            return true;
        }

        if ($user->account_status !== 'active') {
            return false;
        }

        if (!$user->trial_started_at && !$user->premium_started_at && !$user->premium_expires_at) {
            $this->initializeTrial($user);
        }

        return $this->isPremiumActive($user) || $this->isTrialActive($user);
    }

    public function daysRemaining(User $user): int
    {
        if ($user->is_admin) {
            return 0;
        }

        $expiry = $this->isPremiumActive($user)
            ? $user->premium_expires_at
            : ($this->isTrialActive($user) ? $user->trial_expires_at : null);

        if (!$expiry) {
            return 0;
        }

        $secondsRemaining = max(0, now()->diffInSeconds($expiry, false));

        return (int) ceil($secondsRemaining / 86400);
    }

    public function expiry(User $user): ?CarbonInterface
    {
        if ($this->isPremiumActive($user)) {
            return $user->premium_expires_at;
        }

        if ($this->isTrialActive($user)) {
            return $user->trial_expires_at;
        }

        return $user->premium_expires_at ?: $user->trial_expires_at;
    }

    /**
     * Activate premium. Phase 3 exposes the membership state transition for later Phase 9 use.
     * Payment verification must call this only after an authoritative subscription payment is verified.
     */
    public function activatePremium(User $user, ?CarbonInterface $activatedAt = null): User
    {
        $activatedAt = $activatedAt ?: now();
        $base = $user->premium_expires_at && $user->premium_expires_at->isFuture()
            ? $user->premium_expires_at
            : $activatedAt;

        $user->forceFill([
            'premium_status' => SubscriptionStatus::ACTIVE->value,
            'premium_started_at' => $activatedAt,
            'premium_expires_at' => $base->copy()->addDays(self::PREMIUM_DAYS),
        ])->save();

        return $user;
    }

    /**
     * Normalize every user's membership state. Authorization does not depend on this command running.
     */
    public function syncAll(): int
    {
        $count = 0;

        User::query()->chunkById(100, function ($users) use (&$count): void {
            foreach ($users as $user) {
                $this->syncStatus($user);
                $count++;
            }
        });

        return $count;
    }
}
