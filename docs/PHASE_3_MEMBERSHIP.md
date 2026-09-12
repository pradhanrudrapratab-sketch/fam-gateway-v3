# Phase 3 — Trial + Premium Membership

Phase 3 implements the membership/authorization foundation for Fam Gateway v3.

## Lifecycle

- New normal accounts receive one 10-day free trial.
- Trial state is stored on `users`.
- After trial expiry, gateway access is locked.
- Premium is represented as a 30-day membership at ₹299.
- Premium renewal extends from an existing future expiry rather than replacing it.
- Administrators bypass the membership requirement.

## Database fields

Migration: `2026_09_13_000002_add_membership_to_users_table.php`

```text
trial_started_at
trial_expires_at
premium_status
premium_started_at
premium_expires_at
account_status
```

## Membership service

`App\Services\Membership\MembershipService` is the central membership decision layer.

It handles trial initialization, status synchronization, active-state checks, remaining days, expiry selection, premium activation, and bulk status normalization.

## Authorization

`App\Http\Middleware\EnsureGatewayAccess` is registered as `gateway.access`.

Browser requests from locked users redirect to `/subscription`.

API requests return HTTP 403 with:

```json
{
  "success": false,
  "code": "MEMBERSHIP_REQUIRED"
}
```

## API routes protected in Phase 3

```text
POST /api/v1/orders
GET  /api/v1/verify/{order_id}
```

## Pages

```text
/plans
/subscription
```

The dashboard also displays membership status and remaining days.

## Maintenance command

```bash
php artisan membership:sync
```

This command normalizes stored status values. It is not the source of truth for authorization; access checks use the membership timestamps directly.

## Phase 9 boundary

Phase 3 does **not** verify the ₹299 subscription payment. The actual admin UPI + Gmail/IMAP subscription payment flow remains Phase 9.
