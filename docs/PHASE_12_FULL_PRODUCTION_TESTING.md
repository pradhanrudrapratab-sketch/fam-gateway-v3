# Phase 12 — Full Production Testing & Final Hardening

## Status
**IMPLEMENTED** in the current source.

Phase 12 is the final planned implementation phase for Fam Gateway v3. It closes production-readiness gaps discovered while auditing Phase 11 and adds a repeatable test/audit layer.

## Final security fixes

- Public payment pages now require the high-entropy `public_token`; predictable `order_id` values are no longer accepted by `/pay/{identifier}`.
- API-key rotation/revocation now uses the same hashed-key generation path as normal key creation.
- Stored API keys are never rendered as usable credentials.
- Webhook signing secrets are encrypted at rest and shown only once after creation.
- Duplicate successful webhook jobs are idempotently ignored instead of sending the same logical event again.
- Production webhook endpoints require HTTPS.
- Local-host webhook destinations are rejected.
- Webhook creation is rate limited.
- An invalid `UsedUtr::webhook_event_id` write was removed; UTR storage now matches the actual schema.
- `/profile` compatibility aliases were restored alongside `/settings` so the existing authentication/profile tests and older links remain valid.

## Render reliability fixes

The application is designed for Render's disposable filesystem:

```text
Render Web
    │
    ├── Laravel application
    ├── /healthz → database-aware health check
    └── /internal/scheduler ← signed Cloudflare requests

Cloudflare Worker
    ├── */5 * * * * → subscription verification + queue drain
    └── 0 * * * *   → membership sync + queue drain

Supabase PostgreSQL
    ├── persistent source of truth
    └── persistent Laravel queue
```

The landing-page CMS now treats local SQLite as optional cache only. If a fresh Render instance has no SQLite cache/schema, CMS reads fall back to Supabase and CMS writes still commit to Supabase first. A failed disposable-cache refresh cannot turn a successful persistent write into a failed request.

Render health checks use `/healthz`, which returns HTTP 200 only after the active Laravel database connection can execute `select 1`.

## Production audit command

Run after configuring Render environment variables:

```bash
php artisan production:check
```

The command performs non-destructive checks for:

- production environment
- disabled debug mode
- configured application key
- active database connectivity
- IMAP extension
- PostgreSQL PDO driver
- HTTPS application URL

It never prints secret values.

## Automated coverage added

`tests/Feature/Security/Phase12SecurityTest.php` covers:

- API-key hashing at rest
- public-token-only payment pages
- encrypted webhook secret storage
- no persistent webhook-secret rendering

`tests/Feature/Production/Phase12ProductionTest.php` covers:

- database-aware `/healthz`
- global security headers
- `/profile` compatibility

The project should be executed with:

```bash
composer install
php artisan test
```

The build environment used to assemble this archive does not contain `vendor/`, so PHPUnit execution is intentionally not claimed as passed here. PHP syntax, configuration, archive integrity, and static security checks are performed before packaging.

## External launch checklist

These checks require the real deployment environment and cannot be truthfully simulated inside the source archive:

1. Create/configure Supabase PostgreSQL and run Laravel migrations once.
2. Set a strong production `APP_KEY` and `APP_DEBUG=false`.
3. Set `APP_URL` to the final HTTPS Render/custom domain and `SESSION_SECURE_COOKIE=true`.
4. Configure all Firebase production values and authorized domains.
5. Configure merchant Gmail App Password and verify IMAP login.
6. Configure subscription UPI/Gmail values.
7. Confirm Render Web has the Supabase database settings and Cloudflare has the matching Render URL and scheduler secret.
8. Confirm `/healthz` returns HTTP 200 after deployment.
9. Confirm queue jobs are consumed by the Cloudflare-triggered Laravel queue drain.
10. Create a real test merchant and verify the complete ₹1+ payment flow with a controlled payment.
11. Verify wrong-amount, duplicate-UTR, expired-order, and cross-merchant isolation cases.
12. Verify webhook HMAC against the exact raw request body and event ID.
13. Verify retry behavior with a controlled 5xx endpoint.
14. Verify subscription ₹299 verification and 30-day activation.
15. Verify renewal extends an existing active premium period instead of replacing it.
16. Verify Render restart/deploy does not lose users, orders, API keys, webhooks, CMS settings, sessions, or queue records.
17. Verify no secrets are present in Git history or browser responses.
18. Review applicable provider/payment terms and legal obligations before commercial launch.

## Final architecture

```text
FAST CACHE:
SQLite where available / disposable

TRUTH:
Supabase PostgreSQL

IDENTITY:
Firebase Authentication

RUNTIME:
Render Web Service

ASYNC:
Render Background Worker

SCHEDULE:
Cloudflare Worker Cron

PAYMENT SIGNAL:
Gmail IMAP

CUSTOMER PAYMENT:
UPI QR

MERCHANT NOTIFICATION:
Signed HMAC webhook
```

## Final rule

**Feature-complete does not mean externally verified.** Do not accept real customer money until the external launch checklist has been completed against the actual Render, Supabase, Firebase, Gmail, and UPI configuration.
