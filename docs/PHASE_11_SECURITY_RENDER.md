# Phase 11 — Security Hardening + Render Production

## Goals
- Make the Laravel application safe to run on disposable Render instances.
- Keep persistent application state in Supabase PostgreSQL.
- Make cache/session/rate limiting shared across web instances.
- Use a persistent database-backed queue so the queue can be drained by the Free-oriented Cloudflare scheduler without requiring a permanent Render Worker.
- Add baseline browser security headers.
- Add API/subscription rate limits.
- Stop storing newly generated API bearer keys in plaintext.

## Render topology

The original Phase 11 topology included a Render Worker and Render Cron. The final Free-oriented deployment profile supersedes those two services with one Render Web Service plus Cloudflare Worker Cron Triggers.

```text
Render Web Service
  -> Laravel + Apache
  -> DB_CONNECTION=supabase
  -> database cache/session/queue

Cloudflare Worker
  -> */5 * * * *
  -> 0 * * * *
  -> signed POST /internal/scheduler

Supabase PostgreSQL
  -> persistent application DB + queue/cache/session tables
```

See `docs/CLOUDFLARE_FREE_DEPLOYMENT.md` for the final topology.

## API key storage
New keys are generated as normal bearer strings but only their SHA-256 digest is stored in `api_users.api_key`. The full key is shown once through a flash message after creation/rotation. Existing plaintext keys are converted by the Phase 11 migration.

Authentication hashes the presented bearer token before lookup. A temporary legacy fallback supports old/test rows and upgrades them on successful use.

## Rate limits
- API order creation: 60/minute per bearer token.
- API verification: 6/minute per bearer token.
- Public QR generation: 60/minute.
- Public order status: existing 30/minute.
- Subscription create/verify: 6/minute per user.
- Firebase login: existing 10/minute.

Production rate limiting uses the shared Supabase database cache when `CACHE_STORE=database` and `DB_CACHE_CONNECTION=supabase`.

## Browser security headers
The global middleware adds:
- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: SAMEORIGIN`
- `Referrer-Policy: strict-origin-when-cross-origin`
- restrictive `Permissions-Policy`
- HSTS on HTTPS requests

A strict CSP is intentionally deferred because the existing UI contains inline scripts/styles and should be migrated deliberately rather than broken by a blanket policy.

## Render environment
At minimum configure:

```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=<strong generated Laravel key>
APP_URL=https://<your-render-domain>

DB_CONNECTION=supabase
DB_CACHE_CONNECTION=supabase
CACHE_STORE=database
SESSION_DRIVER=database
SESSION_CONNECTION=supabase
QUEUE_CONNECTION=database
DB_QUEUE_CONNECTION=supabase

SUPABASE_DB_HOST=...
SUPABASE_DB_PORT=5432
SUPABASE_DB_DATABASE=postgres
SUPABASE_DB_USERNAME=postgres
SUPABASE_DB_PASSWORD=...
SUPABASE_DB_SSLMODE=require
```

Also copy the Firebase, merchant IMAP, subscription IMAP, and other existing secrets from `.env.example` into Render's environment variables. Never commit their real values.

## Deployment
The included `Dockerfile` installs the PHP IMAP and PostgreSQL extensions, builds Vite assets, installs production Composer dependencies, and serves Laravel from `public/`.

`docker/render-entrypoint.sh` runs migrations, clears/rebuilds Laravel caches, then configures Apache for Render's `$PORT`.

## Important
Render's filesystem is disposable. Do not rely on uploaded local files, local SQLite, local sessions, local cache, or local queue storage for production persistence.

## Phase 11 checklist
- [x] API bearer key hashing
- [x] API verification rate limit
- [x] Shared production cache/session configuration
- [x] Render web service definition
- [x] Cloudflare scheduler-compatible Render web definition
- [x] Docker IMAP extension
- [x] PostgreSQL PHP extension
- [x] HTTPS/security headers
- [x] Production migration/startup script
- [x] Production deployment documentation
- [ ] Actual Render deployment verification
- [ ] Real Supabase migration verification
- [ ] Real Firebase production-domain verification
- [ ] Real Gmail IMAP end-to-end verification
- [ ] Real webhook delivery verification

Those remaining items belong to Phase 12 because they require the user's live infrastructure and credentials.
