# Phase 4 — Payment/Order Engine + 10-minute expiry

## Implemented

- Order amounts are integer paise.
- Every order has an internal `order_id` and a high-entropy `public_token`.
- Public payment URLs use `/pay/{public_token}`.
- New API orders expire after 10 minutes.
- Expired pending orders become `expired`.
- Dynamic paise allocation is serialized by merchant using a database row lock.
- API order creation returns `payment_url`, `qr_url`, `amount`, `status`, and `expires_at`.
- API verification checks API-key merchant ownership before reading an order.
- Public token status is read-only and does not require merchant credentials.
- Payment-link-created sessions also expire after 10 minutes.
- Existing order-ID URLs remain supported for compatibility.

## Statuses

`pending`, `success`, `expired`, `failed`.

## Important boundary

Phase 4 does not redesign the IMAP parser. Hardened IMAP/TLS/UTR matching remains Phase 5. Queue/idempotent webhook hardening remains Phase 6. Subscription payment verification remains Phase 9.
