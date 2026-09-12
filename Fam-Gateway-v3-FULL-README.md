# Fam Gateway v3 — Continuation / Master README

> **Purpose of this README:** This file is the hand-off document for continuing development of Fam Gateway v3 in a new ChatGPT conversation when the current conversation reaches its context/usage limit.
>
> **IMPORTANT:** Always upload **this README + the latest project ZIP** to the new chat before continuing. The ZIP is the actual source of truth for implemented code; this README is the architectural/project memory.

---

# 1. Project Identity

**Project:** Fam Gateway v3  
**Current implementation:** Phase 12 completed — final production-readiness build  
**Base project:** `fam-gateway` Laravel payment-gateway project  
**Current target:** Public SaaS-style UPI payment gateway with merchant accounts, payment verification through Gmail IMAP, payment links, developer API, webhooks, admin panel, and monthly premium membership.

The project is intended to become a public service where new users receive a **10-day free trial**, then must subscribe to the **Exclusive ₹299/month plan** to continue using gateway functionality.

---

# 2. Current Development Status

## Completed

### Phase 8 — Admin Panel + Redirect Analytics
- Dedicated admin Redirect Analytics dashboard.
- Privacy-conscious payment-link event tracking: views, checkout starts, verified successes, and redirects.
- IP/user-agent analytics stored only as keyed HMAC-SHA256 hashes.
- Guarded `/redirect/{publicToken}` endpoint records successful redirects and refuses non-successful orders.
- 7/30/90/365-day admin analytics windows with top-link and recent-redirect reporting.
- Reusable payment links preserved after successful payments; legacy `paid` links normalized to `active`.
- See `docs/PHASE_8_ADMIN_REDIRECT_ANALYTICS.md`.

### Phase 7 — Payment Links + QR-only Checkout
- High-entropy public payment-link slugs.
- Active links create fresh 10-minute payment sessions.
- Merchant enable/disable controls.
- QR-only checkout with no UPI deep-link button.
- Token-scoped, throttled public status polling with minimal data exposure.
- Optional post-payment redirect with countdown.
- Checkout sessions are `noindex,nofollow` and use `no-store` status responses.
- See `docs/PHASE_7_PAYMENT_LINKS.md`.

### Phase 3 — Trial + Premium Membership
- 10-day trial lifecycle implemented.
- Centralized `MembershipService` implemented.
- Trial/premium/account status fields added to `users`.
- Gateway access middleware implemented.
- Admin premium bypass implemented.
- `/plans` and `/subscription` pages added.
- Dashboard membership status added.
- Membership middleware applied to v1 order/verification API routes.
- `membership:sync` maintenance command added.

### Phase 1 — Database Foundation
- Supabase PostgreSQL configured as the canonical/source-of-truth database.
- Local SQLite retained as a fast/disposable cache.
- Hybrid database service added.
- Local cache synchronization commands added.
- Environment-variable based Supabase configuration added.
- Dangerous `/install-db` behavior removed.
- Production credentials are not meant to be committed.
- Database architecture documentation added.

### Phase 2 — Firebase Authentication
- Firebase Authentication integrated as the identity provider.
- Email/password authentication supported.
- Google authentication supported through Firebase.
- Firebase ID tokens are verified server-side by Laravel.
- Firebase UID is linked to the Laravel `users` table.
- Existing users can be linked using email where appropriate.
- Firebase configuration is environment-variable based.
- Password-reset flow is Firebase-based.
- Legacy Socialite authentication flow is no longer the intended authentication architecture.
- Legacy Laravel password/profile authentication UI was removed from the active flow.

### Phase 3 — Trial + Premium Membership
- 10-day trial lifecycle implemented.
- Premium membership state and expiry fields implemented.
- Central membership service and gateway-access middleware implemented.
- Admin membership bypass implemented.
- `/plans` and `/subscription` pages implemented.

### Phase 4 — Payment/Order Engine + 10-minute expiry
- Integer-paise order amounts enforced.
- Orders receive high-entropy public payment tokens.
- New orders expire after exactly 10 minutes.
- Expired pending orders transition to `expired`.
- Dynamic paise allocation is serialized per merchant to avoid concurrent collisions.
- API order creation returns payment URL, QR URL, amount, status, and expiry.
- Merchant order verification is isolated to the authenticated API merchant.
- Public token-scoped order status endpoint added for payment-page polling.
- Payment-link sessions now use 10-minute order expiry.
- Public payment pages accept only high-entropy public tokens; merchant API verification continues to use authenticated order IDs.

## Final implementation status

All planned v3 implementation phases are complete through Phase 12. Before real-money launch, complete the external Render/Supabase/Firebase/Gmail/UPI end-to-end checklist in `docs/PHASE_12_FULL_PRODUCTION_TESTING.md`.

---

# 3. Product Vision

Fam Gateway v3 is a self-hosted/public payment-gateway platform.

The basic merchant flow:

```text
Merchant signs up
       ↓
Firebase authentication
       ↓
10-day trial
       ↓
Merchant configures Gmail IMAP + UPI ID
       ↓
API key generated
       ↓
Merchant creates order/payment link
       ↓
Customer sees QR code
       ↓
Customer pays using any UPI app by scanning QR
       ↓
Merchant Gmail receives payment notification
       ↓
IMAP verification engine parses payment email
       ↓
Payment matched to order
       ↓
Order becomes SUCCESS
       ↓
Webhook queued
       ↓
Merchant receives signed webhook
```

Subscription flow:

```text
New user
   ↓
10-day free trial
   ↓
Trial expires
   ↓
Premium required
   ↓
Exclusive plan ₹299/month
   ↓
User pays admin UPI
   ↓
Admin Gmail receives notification
   ↓
Subscription IMAP verifies ₹299 payment
   ↓
Premium activated for 30 days
```

Admin is exempt from premium requirements.

---

# 4. Core Architecture

```text
                         USER
                          │
                          ▼
                   Firebase Auth
                          │
                          ▼
                  Laravel 13 / Render
                          │
             ┌────────────┼────────────┐
             │            │            │
             ▼            ▼            ▼
          SQLite      Supabase      Queue Worker
          CACHE       PostgreSQL
             │            │            │
             │            │            └── Webhooks
             │            │
             │            ├── Users
             │            ├── Merchant/API config
             │            ├── Orders
             │            ├── Payment links
             │            ├── UTR records
             │            ├── Subscriptions
             │            ├── Webhooks
             │            └── Website settings
             │
             └── Fast local reads


Merchant payment:
Customer → QR → UPI → Merchant Gmail → IMAP → Verification → DB → Webhook

Subscription:
User → Admin QR → UPI → Admin Gmail → Subscription IMAP → Verification → Premium
```

---

# 5. Database Philosophy

## Supabase PostgreSQL = SOURCE OF TRUTH

All important persistent state belongs to Supabase.

Examples:
- users
- merchant configuration
- API keys
- orders
- payment links
- transactions
- UTR records
- subscriptions
- webhook endpoints
- webhook logs
- website settings
- redirect analytics

## SQLite = CACHE

SQLite exists for speed.

Normal read:

```text
Request
  ↓
SQLite
  ↓
return quickly
```

Cache miss/stale:

```text
SQLite miss/stale
  ↓
Supabase
  ↓
update SQLite
  ↓
return
```

Write:

```text
Request
  ↓
validate
  ↓
write to Supabase
  ↓
successful commit
  ↓
refresh/upsert SQLite
  ↓
return
```

## Critical rule

SQLite must never become the authoritative payment/security database.

For payment status, subscription authorization, security-sensitive decisions, or anything where stale data could cause financial damage:

```text
Prefer authoritative Supabase state
```

SQLite is disposable. If a Render instance restarts, the cache can be rebuilt from Supabase.

---

# 6. Render Deployment Philosophy

Recommended production topology:

```text
Render Web Service
 └── Laravel application
      ├── Web/API
      ├── Dashboard
      ├── Payment pages
      └── signed /internal/scheduler endpoint

Cloudflare Worker
 ├── Cron: every 5 minutes
 └── Cron: hourly
      └── securely invokes Laravel scheduler + queue drain

Supabase
 └── PostgreSQL + persistent Laravel queue/cache/session state

Firebase
 └── Authentication
```

Do not use local SQLite as permanent storage on Render.

Render filesystem should be treated as disposable for this project.

---

# 7. Environment Configuration

Environment secrets must remain in `.env` / Render environment variables and must never be committed to GitHub.

Current/expected variables include:

```env
APP_KEY=
APP_URL=

SUPABASE_DB_HOST=
SUPABASE_DB_PORT=
SUPABASE_DB_DATABASE=
SUPABASE_DB_USERNAME=
SUPABASE_DB_PASSWORD=

FIREBASE_PROJECT_ID=
FIREBASE_CLIENT_EMAIL=
FIREBASE_PRIVATE_KEY=

FIREBASE_API_KEY=
FIREBASE_AUTH_DOMAIN=
FIREBASE_STORAGE_BUCKET=
FIREBASE_MESSAGING_SENDER_ID=
FIREBASE_APP_ID=

QUEUE_CONNECTION=
CACHE_DRIVER=
SESSION_DRIVER=
```

Names should follow the actual `.env.example` in the latest ZIP if they differ.

Never invent credentials.

---

# 8. Phase 1 — Database Foundation

## Objective

Create a hybrid data layer:

```text
Supabase PostgreSQL = persistent source of truth
SQLite = local read cache
```

## Implemented concepts

### HybridDatabase service

Responsibilities:
- read from local SQLite when safe
- fall back to Supabase on cache miss
- write persistent changes to Supabase
- refresh/update SQLite after successful writes
- synchronize cache from Supabase

### Artisan commands

Expected commands:

```bash
php artisan db:sync-local
php artisan db:sync-local users
php artisan db:hybrid-health
```

Check the latest project source before relying on exact command signatures.

## Phase 1 security decisions

- Old dangerous `/install-db` route was removed.
- No production database should be wiped through a public URL.
- SQLite is not treated as the permanent database.
- Supabase credentials come from environment variables.

---

# 9. Phase 2 — Firebase Authentication

## Authentication provider

Firebase Authentication is the identity layer.

Supported methods:

### Email/password

```text
Signup
 ↓
Firebase account
 ↓
ID token
 ↓
Laravel verifies token
 ↓
users.firebase_uid
```

### Google

```text
Google Sign-In
 ↓
Firebase
 ↓
ID token
 ↓
Laravel server-side verification
 ↓
local user mapping
```

## User identity

The Laravel user record should store:

```text
firebase_uid
email
name
avatar
```

Firebase UID is the stable identity key.

## Important security rule

Never trust a Firebase UID sent directly by the browser.

Laravel must verify the Firebase ID token server-side and derive the UID from the verified token.

---

# 10. Phase 3 — Trial + Premium Membership

## Status

**IMPLEMENTED** in the current source.

## Membership model

Every normal user receives a one-time 10-day free trial. Membership state is stored on `users` with:

```text
trial_started_at
trial_expires_at
premium_status
premium_started_at
premium_expires_at
account_status
```

## Central service

`MembershipService` is the authoritative application-level membership decision layer. It provides:

```text
initializeTrial()
isTrialActive()
isPremiumActive()
hasGatewayAccess()
status()
daysRemaining()
expiry()
activatePremium()
syncStatus()
syncAll()
```

The service is deliberately centralized so controllers and middleware do not implement independent trial/premium rules.

## Trial initialization

Firebase-created users initialize the trial exactly once after verified identity is mapped to the Laravel `users` row. The legacy Laravel registration path also initializes the same membership state if used. Existing users are backfilled once by the Phase 3 migration.

```text
trial_started_at = account creation / migration time
trial_expires_at = +10 days
premium_status = TRIAL
account_status = ACTIVE
```

## Premium

```text
Plan: Exclusive
Price: ₹299 / 30 days
```

The membership service already contains the premium activation transition, including renewal behavior of `existing expiry + 30 days` when the current premium period is still active. Actual ₹299 payment verification remains Phase 9.

## Access middleware

`EnsureGatewayAccess` is registered as the `gateway.access` middleware. It protects authenticated gateway functionality and returns a JSON `403 MEMBERSHIP_REQUIRED` for API requests, or redirects locked browser users to `/subscription`.

Admins bypass membership through `is_admin`.

## API protection

The Phase 3 membership middleware is applied to the v1 order and verification endpoints. This establishes the membership enforcement layer required by the later payment phases.

## Pages

Implemented:

```text
/plans
/subscription
```

The dashboard now displays the current membership state and remaining days. The authenticated navigation includes Subscription.

## Expiry behavior

Authorization is timestamp-aware and does not depend on a scheduler having already normalized the stored status. The `membership:sync` command is a maintenance/normalization tool, not the authority for access.

## SQLite safety

Membership authorization must not be granted from stale SQLite cache state. Security-sensitive access decisions are made from the authoritative Eloquent/Supabase-backed state. SQLite remains a cache.

## Phase 3 tests

The phase should be verified for:

- trial initialization
- one-time trial behavior
- trial expiry
- premium activation/renewal
- premium expiry
- admin bypass
- locked browser access
- locked API access
- inactive accounts

# 11. Phase 4 — Payment + Order Engine

## Implementation status

Phase 4 is complete. The implementation includes: integer-paise amounts, high-entropy public payment tokens, 10-minute expiry, serialized dynamic-paise allocation per merchant, merchant-scoped verification, and token-scoped public checkout status.

## 10-minute expiration

Every newly created payment order:

```text
created_at
+
10 minutes
=
expires_at
```

Status:

```text
PENDING
 ↓
10 minutes
 ↓
EXPIRED
```

A payment must never remain pending forever.

## Public payment token

Do not use predictable order IDs as the only public security token.

Recommended separation:

```text
Internal order ID:
FAMPAY20260913XXXX

Public payment token:
pay_<high-entropy-random-token>
```

Public URL:

```text
/pay/pay_<token>
```

## API order

Expected conceptual endpoint:

```http
POST /api/v1/orders
Authorization: Bearer FAM_LIVE_...
```

Response should include:
- order identifier
- public payment URL
- QR URL
- amount
- expiry
- status

Implemented response schema:
- `id` — internal order identifier
- `amount` — integer paise
- `currency` — INR
- `receipt` — optional merchant receipt
- `status` — pending
- `payment_url` — public `/pay/pay_<token>` URL
- `payment_link` — UPI URI
- `qr_url` — QR endpoint URL
- `expires_at` — ISO-8601 expiry timestamp
- `created_at` — Unix timestamp

Phase 4 also adds API-key authentication before gateway membership authorization, merchant ownership checks during verification, and a public token-scoped read-only status endpoint for the checkout page.

---

# 12. Phase 5 — Hardened IMAP Verification

This is the most sensitive subsystem.

## Merchant configuration

Each merchant/API account can configure:

```text
Gmail address
Gmail App Password
UPI ID
```

Gmail App Password must be encrypted at rest.

Do NOT store it as plaintext.

## TLS

Do NOT use:

```text
novalidate-cert
```

Production IMAP must validate the TLS certificate.

## Verification signals

Use multiple parsed signals:

```text
amount
UTR
transaction ID
sender/payment metadata
timestamp
merchant identity
```

The system should not pretend that amount alone proves ownership of a payment.

## Dynamic paise

Example:

```text
₹100.00
₹100.01
₹100.02
...
```

Purpose:

Reduce collisions when multiple orders have the same requested amount.

### Critical implementation requirement

Amount reservation must be concurrency-safe.

A plain:

```text
check → increment → insert
```

is not enough.

Use appropriate database transaction/locking/unique constraints.

## UTR deduplication

Planned table:

```text
used_utrs
 ├── id
 ├── merchant_id
 ├── utr
 ├── transaction_id
 ├── order_id
 └── used_at
```

Recommended unique constraint:

```text
merchant_id + utr
```

A global `utr` lookup should not accidentally cross merchant boundaries.

---

## Phase 5 implementation status

Phase 5 is implemented. The Laravel build now encrypts Gmail App Passwords at rest, validates Gmail IMAP TLS certificates, uses real merchant-scoped UTR deduplication, atomically claims payments, rejects amount-only matches, and throttles IMAP verification per merchant. See `docs/PHASE_5_IMAP_SECURITY.md`.

# 13. IMAP Throttling

Frontend polling must not create a new Gmail connection every few seconds for every user.

Recommended behavior:

```text
Browser polls
 ↓
verification endpoint
 ↓
throttle/cache lock
 ↓
IMAP check only when allowed
```

Target concept:

```text
IMAP check approximately every 10 seconds per relevant account/order,
rather than every browser poll.
```

Exact locking strategy should be implemented carefully.

For higher scale, IMAP verification should move to queue/background processing.

---

# 14. Phase 6 — Webhook System

Payment success:

```text
DB transaction
 ↓
dispatch webhook job
 ↓
queue
 ↓
merchant endpoint
```

## HMAC

Signature:

```text
HMAC-SHA256(payload, webhook_secret)
```

Header:

```text
X-FamAPI-Signature
```

## Retry

Target:

```text
Attempt 1
 ↓ 30 sec
Attempt 2
 ↓ 2 min
Attempt 3
 ↓ 5 min
```

Use Laravel queued jobs.

## Logging

`webhook_logs` should capture:
- webhook ID
- order ID
- attempt
- payload
- response code
- response body
- status
- timestamps

## Idempotency

Add a unique event identifier.

Recommended:

```text
X-FamAPI-Event-ID
```

Merchant should be able to safely ignore duplicate deliveries.

Webhook retries must not create duplicate business transactions on the merchant side.

---

# 15. Phase 7 — Payment Links + QR-only Page

## Payment link

Conceptual URL:

```text
/pay/pay_xxxxxxxxx
```

When opened:

```text
Payment Link
 ↓
create/locate temporary order
 ↓
10-minute payment session
```

## QR-only payment page

Remove:

```text
Open Payment App
UPI deep-link button
```

Keep:

```text
₹ amount
QR code
expiry countdown
payment status
```

Customer pays only by scanning the QR.

## Expiry

After 10 minutes:

```text
Payment Expired
```

No new payment should be accepted against that expired order.

---

# 16. Phase 8 — Admin Panel + Redirect Analytics

Admin routes use authentication + admin authorization.

## Implemented

The existing admin panel now includes:

```text
Dashboard
Users
Transactions
Redirect Analytics
System Health
```

Phase 8 adds the dedicated Redirect Analytics screen at:

```text
/admin/redirect-analytics
```

Analytics supports 7, 30, 90 and 365-day windows and reports:

```text
Public link views
Checkout starts
Verified payment successes
Successful redirects
Overall conversion rate
Top payment links
Recent redirects
```

## Privacy

Raw visitor IP addresses are not stored. Visitor IP and user-agent values are reduced to keyed HMAC-SHA256 hashes. Referrers are truncated to 2048 characters.

## Redirect security

Successful redirects use:

```text
/redirect/{publicToken}
```

The endpoint checks that the public token maps to an existing order, the order has a merchant redirect URL, and the order status is `success` before sending the browser to the merchant URL. Redirect analytics are observational and cannot mark an order as paid.

## Reusable payment links

Payment links remain reusable after a successful order. The order is the payment record; merchants can disable a link explicitly. Legacy Phase 7 rows that were incorrectly marked `paid` are normalized back to `active` by the Phase 8 migration.

---

# 17. Phase 9 — Subscription Payment System

This is separate from merchant payment verification.

## Admin configuration

Admin panel:

```text
Subscription Settings
```

Fields:

```text
Admin UPI ID
Admin Gmail address
Admin Gmail App Password
```

Credentials encrypted at rest.

## Subscription flow

```text
User selects ₹299 plan
 ↓
Subscription payment QR
 ↓
User scans QR
 ↓
Pays ₹299
 ↓
Admin Gmail receives payment email
 ↓
Subscription IMAP engine checks email
 ↓
Amount + UTR/transaction information validated
 ↓
subscription activated
```

## Duration

New subscription:

```text
30 days
```

Renewal:

```text
existing expiry + 30 days
```

not:

```text
payment date + 30 days
```

This preserves unused subscription time.

## Admin bypass

Admin can use all gateway functionality without purchasing the premium plan.

---

# 18. Phase 10 — Landing Page CMS

Admin can modify public landing page content without code changes.

## Header

Configurable:
- logo
- brand name
- navigation
- CTA
- header text

## Contact section/button

Configurable:
- title
- description
- email
- Telegram
- Instagram
- WhatsApp
- other contact details

## Footer

Configurable:
- footer text
- copyright
- links
- social links

Data flow:

```text
Admin changes CMS
 ↓
Supabase
 ↓
SQLite cache
 ↓
Landing page
```

---

# 19. Developer Links in Burger Menu

Every burger menu should end with these two links:

```text
Developer Portfolio
mrkanha.likesyou.org

Developer Social Media
Instagram: @mrkrishna.in
```

These are developer branding links.

Do not replace them accidentally during later UI work.

---

# 20. Security Requirements

Before production, all of these must be satisfied.

## Critical

- Remove `/install-db`.
- Never expose database reset functionality publicly.
- Encrypt Gmail App Passwords at rest.
- Never commit `.env`.
- Never commit real Firebase credentials/private keys.
- Validate IMAP TLS certificates.
- Authenticate protected API endpoints.
- Authorize access by merchant/user identity.
- Do not let one merchant access another merchant's orders/webhooks/configuration.
- Use high-entropy public payment tokens.
- Make dynamic amount allocation race-safe.
- Make webhook delivery idempotent.
- Validate webhook signatures correctly.
- Enforce API key expiry.
- Enforce premium/trial status consistently.
- Prevent duplicate UTR usage within the correct merchant scope.
- Avoid trusting stale SQLite data for security/financial decisions.

---

# 21. Previous Project Lessons

The original Next.js `famapi-clone-v2` had these known weaknesses:

1. Gmail App Password plaintext.
2. Payment matching primarily based on amount/time.
3. Duplicate same-amount payments could collide.
4. IMAP latency could cause false pending states.
5. Webhook implementation was inconsistent.
6. Webhook authentication was weaker than intended.
7. `/api/webhooks` user isolation was incorrect.
8. Local/dev DB was included.
9. Payment link expiry behavior was incomplete.
10. There were duplicate verification implementations.

The Laravel rewrite improved:
- queue-based webhooks
- webhook logging
- UTR storage/deduplication
- dynamic paise
- admin panel
- structured IMAP service

But the rewrite still required hardening, especially around:
- transaction matching
- concurrency
- API authorization
- secret storage
- TLS
- expiry enforcement
- webhook idempotency

These lessons must remain in mind during v3 development.

---

# 22. Existing Laravel Codebase Direction

The existing `fam-gateway` source is the starting point.

Do not blindly preserve old implementations.

For each module:
1. inspect current implementation
2. compare with this architecture
3. identify legacy behavior
4. refactor rather than duplicate logic
5. test
6. document the new behavior

Avoid having multiple independent implementations of payment verification.

There should be one authoritative verification engine.

---

# 23. Coding Rules for Future Phases

## Rule 1 — Plan first

Before coding a phase:
- inspect current files
- list files to change
- list migrations
- list routes
- list services
- list middleware
- define data flow
- identify security implications

Then implement.

## Rule 2 — Do not assume planned features exist

The README describes target architecture. The actual ZIP determines implementation status.

## Rule 3 — No duplicate payment logic

One verification engine should be shared by:
- normal API orders
- payment links
- subscription verification where practical, with separate configuration/context.

## Rule 4 — Source of truth

```text
Supabase = persistent truth
SQLite = cache
```

## Rule 5 — Secrets

Never hardcode:
- Firebase private key
- Gmail password
- Supabase password
- API secrets
- webhook secrets

## Rule 6 — Financial operations

Use:
- integer paise
- database transactions
- unique constraints
- idempotency
- explicit statuses
- audit logs

Avoid floating-point currency calculations.

---

# 23. Phase 9 — ₹299 Subscription Payment Verification

## Status

**IMPLEMENTED** in the current source.

## Objective

Connect the Phase 3 membership engine to a real ₹299 UPI subscription flow verified through the platform administrator's Gmail IMAP mailbox.

Flow:

```text
User
 ↓
/subscription
 ↓
Create ₹299 payment session
 ↓
15-minute payment session
 ↓
UPI QR / UPI deep link
 ↓
User pays exactly ₹299
 ↓
Admin Gmail receives payment notification
 ↓
User presses "I've Paid — Verify Payment"
 ↓
Subscription IMAP parser
 ↓
Exact ₹299 + UTR + payment-time checks
 ↓
Atomic subscription payment claim
 ↓
MembershipService::activatePremium()
 ↓
Premium ACTIVE for 30 days
```

## Database

Added:

```text
subscription_payments
```

Important fields:

```text
user_id
payment_id
public_token
amount
status
utr
transaction_id
sender_name
payment_time
expires_at
verified_at
metadata
```

`amount` is integer paise and the subscription amount is always:

```text
29900 paise = ₹299.00
```

`payment_id` and `public_token` are high-entropy unique identifiers.

## Subscription payment statuses

```text
PENDING
VERIFIED
EXPIRED
FAILED
```

Implemented in:

```text
App\Enums\SubscriptionPaymentStatus
```

## SubscriptionPaymentService

Central service:

```text
App\Services\Subscription\SubscriptionPaymentService
```

Responsibilities:

- create a ₹299 subscription payment session
- expire stale sessions
- generate the UPI deep link
- connect to the administrator Gmail mailbox
- parse payment emails
- require a UTR
- require the exact ₹299 amount
- enforce a payment-time window
- reject already-used UTRs
- atomically claim the payment
- activate premium only after the payment row is verified
- safely handle concurrent verification

Premium activation remains centralized in `MembershipService`.

## Configuration

New server-side environment variables:

```env
SUBSCRIPTION_UPI_ID=
SUBSCRIPTION_GMAIL_USER=
SUBSCRIPTION_GMAIL_APP_PASSWORD=

SUBSCRIPTION_IMAP_HOST=imap.gmail.com
SUBSCRIPTION_IMAP_PORT=993
SUBSCRIPTION_IMAP_VALIDATE_TLS=true
SUBSCRIPTION_IMAP_LOOKBACK_DAYS=2
SUBSCRIPTION_IMAP_MAX_EMAILS=25
```

The Gmail app password must never be exposed to the browser or committed to Git.

TLS certificate validation remains enabled by default.

## User routes

```text
GET  /subscription
POST /subscription/create
POST /subscription/verify
```

A user can only verify their own subscription payment.

Admins are blocked from creating subscription payments because they already bypass membership.

## Checkout UX

The subscription page now supports:

- ₹299 / 30 days plan
- payment session creation
- UPI deep link
- QR checkout
- payment ID display
- expiry display
- "I've Paid — Verify Payment" action
- success/error feedback
- configuration warning when subscription UPI is not configured

No payment screenshot upload is required.

## Artisan maintenance command

```bash
php artisan subscription:verify
php artisan subscription:verify --payment=FAMSUB...
```

The command checks pending subscription payments through the same verification service.

## Security model

Subscription verification does **not** trust:

- browser-submitted "paid" flags
- screenshots
- client-side membership status
- arbitrary payment IDs without ownership

The server verifies the payment against the configured administrator Gmail mailbox.

Verification requires:

```text
pending subscription session
+ exact ₹299 amount
+ UTR
+ plausible payment timestamp
+ unused UTR
```

The membership activation and verified payment transition occur inside a database transaction.

## Important limitation

Because this architecture uses Gmail notification data rather than an official payment-provider API, a ₹299 payment notification may not contain the original UPI `tr`/payment ID. The current verifier therefore uses the exact amount, UTR, and payment timestamp to claim a pending session.

This is suitable for the project's current self-hosted architecture, but it is **not equivalent to provider-side transaction verification**. Before public commercial deployment, an official payment-provider integration should replace or supplement this mechanism.

## Phase 9 tests

Added coverage for:

- ₹299 payment creation
- unique payment identifiers
- UPI deep-link generation
- admin subscription restriction
- pending payment expiry
- authenticated payment creation
- cross-user payment verification protection

# 24. Suggested Status Models

## Order

```text
PENDING
SUCCESS
EXPIRED
FAILED
```

## Payment Link

```text
ACTIVE
EXPIRED
DISABLED
```

## API User

```text
ACTIVE
SUSPENDED
EXPIRED
```

## Subscription

```text
TRIAL
ACTIVE
EXPIRED
CANCELLED
```

Keep statuses centralized in enums/constants where possible.

---

# 25. Suggested User Lifecycle

```text
SIGNUP
  ↓
TRIAL (10 days)
  ↓
┌───────────────┐
│ Trial active  │
└───────┬───────┘
        │
        ▼
Trial expires
        │
        ▼
PREMIUM REQUIRED
        │
        ▼
Pay ₹299
        │
        ▼
Payment verified
        │
        ▼
PREMIUM ACTIVE (30 days)
        │
        ▼
Expires
        │
        ├── renew → +30 days
        │
        └── remain locked
```

Admin:

```text
ADMIN
 ↓
bypass membership requirement
```

---

# 26. Suggested Page Map

## Public

```text
/
 /plans
 /login
 /signup
 /forgot-password
 /pay/{public-token}
```

## Authenticated merchant

```text
/dashboard
/orders
/transactions
/payment-links
/api-keys
/webhooks
/redirect-urls
/subscription
/settings
/documentation
```

## Admin

```text
/admin
/admin/users
/admin/users/{id}
/admin/subscriptions
/admin/orders
/admin/transactions
/admin/payment-links
/admin/redirect-analytics
/admin/webhooks
/admin/imap
/admin/subscription-settings
/admin/website
/admin/system-health
```

Exact routes can change during implementation.

---

# 27. Suggested API Map

```text
POST   /api/v1/orders
GET    /api/v1/orders/{id}
GET    /api/v1/verify/{id}

POST   /api/v1/payment-links
GET    /api/v1/payment-links/{token}

GET    /api/v1/webhooks
POST   /api/v1/webhooks
DELETE /api/v1/webhooks/{id}
```

All merchant API endpoints must enforce:
- valid API key
- API key status
- API key expiry
- merchant ownership
- premium/trial authorization

unless intentionally public.

---

# 28. Payment Verification Safety Model

The intended model is:

```text
Order
 ├── merchant
 ├── expected amount
 ├── creation time
 ├── expiry
 ├── public token
 └── status

Email
 ├── parsed amount
 ├── UTR
 ├── transaction ID
 ├── sender
 └── received time

Verification
 ├── merchant scope
 ├── amount
 ├── time window
 ├── UTR
 ├── transaction ID where available
 ├── unused UTR
 └── order state
```

A successful match must be atomic:

```text
verify
 ↓
reserve/mark UTR
 ↓
mark order SUCCESS
 ↓
commit
 ↓
dispatch webhook
```

Do not dispatch a successful webhook before the payment state is safely committed.

---

# 29. SQLite Cache Rules

Cacheable:
- dashboard summaries
- website CMS settings
- user display data
- static configuration
- frequently read non-critical records

Prefer authoritative Supabase reads for:
- payment state
- subscription authorization
- API key validity
- financial totals when accuracy is required
- UTR usage
- security-sensitive authorization

Cache invalidation should be explicit.

If uncertain:

```text
Read Supabase.
```

---

# 30. Testing Strategy

Every phase should include tests where practical.

## Authentication

- email signup
- email login
- Google login
- invalid token
- expired token
- disabled Firebase user
- user mapping

## Database

- Supabase connection
- SQLite cache
- cache miss
- cache refresh
- write + cache update
- restart + rebuild

## Payments

- correct amount
- wrong amount
- expired order
- duplicate UTR
- simultaneous orders
- same requested amount
- multiple merchants
- payment after expiry

## Webhooks

- valid HMAC
- invalid HMAC
- retry
- timeout
- duplicate event
- webhook log creation

## Membership

- trial starts
- trial expires
- premium activates
- renewal extends from existing expiry
- expired premium blocks gateway
- admin bypass

---

# 31. Production Checklist

Before public launch:

```text
[ ] APP_ENV=production
[ ] APP_DEBUG=false
[ ] Strong APP_KEY
[ ] HTTPS
[ ] Supabase SSL
[ ] Firebase production configuration
[ ] Firebase authorized domains
[x] Gmail App Password encryption
[x] IMAP certificate verification
[ ] No install/reset route
[ ] No debug routes
[ ] No test credentials
[ ] No secrets in Git
[ ] API rate limiting
[ ] Authenticated verify endpoint
[ ] Merchant isolation
[ ] 10-minute expiry enforced
[ ] Race-safe amount allocation
[x] UTR deduplication
[ ] Webhook HMAC
[ ] Webhook idempotency
[ ] Cloudflare queue-drain scheduler running
[ ] Cloudflare Scheduler configured
[ ] Error logging
[ ] Health check
[ ] Database backup strategy
[ ] Privacy/security review
[ ] End-to-end payment testing
```

---

# 32. Important Product Assumption

This system relies on Gmail payment notifications and UPI payment information rather than an official payment-provider API.

That means verification reliability depends on:
- Gmail delivery
- notification format
- IMAP availability
- parsing rules
- UPI notification contents
- timing

Therefore the product must not claim stronger payment guarantees than the underlying verification mechanism provides.

Before public commercial use, review the applicable terms, policies, financial/payment regulations, and merchant obligations for the jurisdictions/providers involved.

---

# 33. Continuation Instructions for a New Chat

The planned v3 implementation is complete through Phase 12. If future maintenance is required, upload:

1. the latest project ZIP
2. this README

Then state the exact bug, enhancement, or production issue to investigate. Do not restart completed phases unless the source audit shows a regression or security defect.

Before accepting real customer money, use `docs/PHASE_12_FULL_PRODUCTION_TESTING.md` for the external deployment checklist.

# 34. Phase Progress Tracker

```text
[✓] Phase 1 — Database Foundation
[✓] Phase 2 — Firebase Authentication
[✓] Phase 3 — Trial + Premium Membership
[✓] Phase 4 — Payment/Order Engine + 10-minute expiry
[✓] Phase 5 — Hardened IMAP Verification
[✓] Phase 6 — Webhooks + Queue + Idempotency
[✓] Phase 7 — Payment Links + QR-only checkout
[✓] Phase 8 — Admin + Redirect Analytics
[✓] Phase 9 — Subscription Payment Verification
[✓] Phase 10 — Landing Page CMS
[✓] Phase 11 — Security + Render Production
[✓] Phase 12 — Full Production Testing
```

---

# 35. Current Handoff Snapshot

At the moment this README was generated:

```text
Project:
Fam Gateway v3

Framework:
Laravel 13

Database:
Supabase PostgreSQL + local SQLite cache

Authentication:
Firebase Authentication

Completed:
Phase 1
Phase 2
Phase 3
Phase 4
Phase 5
Phase 6
Phase 7
Phase 8
Phase 9
Phase 10
Phase 11
Phase 12

Next:
External production verification / maintenance

Target membership:
10-day free trial
₹299/month
30-day premium period

Payment checkout:
QR only
No "Open Payment App" button

Payment expiry:
10 minutes

Admin:
Premium bypass
Subscription payment IMAP
UPI configuration
Website CMS
Redirect URL analytics
Subscription verification

Developer branding:
Portfolio: mrkanha.likesyou.org
Instagram: @mrkrishna.in
```

---

# 36. Final Rule for Future Development

**Do not sacrifice payment correctness for speed.**

Fast UI can come from SQLite caching.

Financial correctness must come from:
- Supabase transactions
- atomic state transitions
- unique constraints
- proper authentication
- proper authorization
- deterministic payment matching
- idempotent webhooks
- encrypted secrets

The guiding architecture is:

```text
FAST:
SQLite cache

TRUTH:
Supabase

IDENTITY:
Firebase

RUNTIME:
Render

ASYNC:
Supabase-backed Laravel queue, drained by Cloudflare Worker scheduler

PAYMENT SIGNAL:
Gmail IMAP

CUSTOMER PAYMENT:
UPI QR

MERCHANT NOTIFICATION:
Signed webhook
```

**This README is a living document. Current completed phase: Phase 12 — Full Production Testing. The implementation is feature-complete for the planned v3 scope; external production verification remains mandatory before accepting real customer payments.**


# 37. Phase 11 — Security + Render Production

## Status
**IMPLEMENTED** in the current source.

Phase 11 hardens the application for Render's disposable filesystem and multi-service runtime. The production deployment uses Supabase PostgreSQL as the Laravel application's authoritative database, shared database-backed cache/session storage, and a dedicated queue worker.

### Security changes
- New API bearer keys are stored as SHA-256 digests rather than plaintext.
- Full API keys are displayed only once after creation/rotation.
- Legacy plaintext API keys are converted by migration and can be upgraded on first successful legacy authentication.
- API order creation and verification are rate limited.
- Subscription operations are rate limited.
- QR generation is rate limited.
- Global security headers added.
- HSTS is enabled when traffic is HTTPS.

### Render files
- `Dockerfile`
- `docker/render-entrypoint.sh`
- `render.yaml`
- `docs/PHASE_11_SECURITY_RENDER.md`

### Production storage rule
For Render production, set:

```env
DB_CONNECTION=supabase
CACHE_STORE=database
DB_CACHE_CONNECTION=supabase
SESSION_DRIVER=database
SESSION_CONNECTION=supabase
QUEUE_CONNECTION=database
DB_QUEUE_CONNECTION=supabase
```

This prevents web/worker instances from depending on separate ephemeral SQLite files.

### Cloudflare scheduler + queue drain
Webhook delivery remains in the persistent Supabase-backed Laravel queue. No permanent Render Worker is required in the Free-oriented profile. Cloudflare invokes `/internal/scheduler` with a timestamped HMAC signature. Laravel then runs a bounded `queue:work --stop-when-empty` batch.

Cloudflare Cron Triggers run:
- every 5 minutes → `subscription:verify` + queue drain
- every hour → `membership:sync` + queue drain

See `docs/CLOUDFLARE_FREE_DEPLOYMENT.md` and `cloudflare-worker/` for the deployment configuration.

### Final status
Phase 12 implementation is complete. Actual deployment and real-money end-to-end verification must be performed against the live Render/Supabase/Firebase/Gmail/UPI environment.


# 38. Phase 12 — Full Production Testing & Final Hardening

## Status
**IMPLEMENTED** in the current source.

Phase 12 is the final planned implementation phase. It closes production-readiness gaps discovered during the Phase 11 audit and adds repeatable security/health tests.

### Final hardening
- Public payment pages require high-entropy public tokens; predictable order IDs are not accepted by `/pay/{identifier}`.
- API-key rotation uses the same hashed-key path as creation.
- API keys are never rendered as usable credentials from persistent storage.
- Webhook secrets are encrypted at rest and shown only once after creation.
- Duplicate successful webhook jobs are idempotently ignored.
- Production webhook URLs require HTTPS and local hostnames are rejected.
- Webhook creation is rate limited.
- Invalid `UsedUtr` event-column writes were removed.
- `/profile` compatibility aliases were restored alongside `/settings`.

### Render reliability
- `/healthz` performs a real database connectivity check and is used by Render health checks.
- Landing-page CMS writes commit to Supabase first. SQLite synchronization is best-effort because Render's local filesystem is disposable.
- CMS reads fall back to Supabase when the local cache is empty/unavailable.
- Render Web uses Supabase for persistent state; Cloudflare Worker Cron Triggers securely invoke Laravel to run scheduled commands and drain the persistent queue.

### Automated validation
Added:
- `tests/Feature/Security/Phase12SecurityTest.php`
- `tests/Feature/Production/Phase12ProductionTest.php`
- `php artisan production:check`

PHP syntax and archive integrity are validated during packaging. PHPUnit execution requires installing the project's Composer dependencies and must be run in the deployment/CI environment.

### Final rule
**Feature-complete does not mean externally verified.** Complete the external launch checklist in `docs/PHASE_12_FULL_PRODUCTION_TESTING.md` before accepting real customer payments.
