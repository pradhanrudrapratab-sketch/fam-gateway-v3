# Phase 7 — Payment Links + QR-only Checkout

## Implemented

- Public payment-link URLs use high-entropy `pay_` slugs.
- Opening an active payment link creates a fresh merchant-scoped 10-minute order.
- Payment-link orders use the existing Phase 4 dynamic-paise allocation.
- Disabled payment links cannot create new payment sessions.
- Merchant dashboard can enable/disable links and delete them.
- QR-only checkout: no UPI deep-link / “Open Payment App” button is exposed.
- Checkout polls a token-scoped public status endpoint every 3 seconds.
- Public checkout status is deliberately minimal and does not expose UTR, transaction ID, or internal order ID.
- Public status polling is throttled and responses are marked `no-store`.
- Expired sessions are rejected and cannot be reused as pending payments.
- Optional merchant redirect runs after successful verification with a short countdown and a manual Continue button.
- Checkout uses `noindex,nofollow` to avoid indexing public payment sessions.

## Safety rules

- Payment-link ownership is enforced on merchant actions.
- Link activation/deactivation never changes existing orders.
- Each checkout visit gets a new public token and new 10-minute payment session.
- Supabase remains the source of truth; SQLite remains disposable cache.
