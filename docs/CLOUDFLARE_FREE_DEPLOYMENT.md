# Render Free + Cloudflare Scheduler Deployment

## Purpose

This deployment profile removes the Render Background Worker and Render Cron services. Render runs only the Laravel Web Service. Cloudflare Workers Cron Triggers wake the Render application and ask Laravel to perform scheduled maintenance and drain a bounded batch from the persistent Supabase-backed queue.

## Architecture

```text
Cloudflare Worker
  ├─ */5 * * * *  → POST /internal/scheduler (frequent)
  └─ 0 * * * *    → POST /internal/scheduler (hourly)
                         │
                         │ timestamped HMAC-SHA256
                         ▼
                   Render Web
                         │
             ┌───────────┴───────────┐
             ▼                       ▼
     subscription:verify      queue:work --stop-when-empty
             │                       │
             └──────────────┬────────┘
                            ▼
                    Supabase PostgreSQL
```

## Why the queue stays on Supabase

Payment-success webhooks remain asynchronous from the payment verification path: the application writes a durable Laravel queue record to Supabase. The Cloudflare-triggered scheduler later drains a small number of jobs. This avoids making the payment request depend on a merchant webhook being online while also avoiding a permanently running Render Worker.

## Security

The scheduler endpoint is not protected by a public API key or a static bearer token. Cloudflare sends:

- `X-Fam-Scheduler-Task`
- `X-Fam-Scheduler-Timestamp`
- `X-Fam-Scheduler-Signature`

The signature is:

```text
hex(HMAC-SHA256(secret, timestamp + "." + task))
```

Laravel rejects missing/invalid signatures and timestamps older than the configured skew window. A database-backed lock prevents overlapping runs of the same task.

## Render environment

Keep the persistent queue on the database:

```env
DB_CONNECTION=supabase
CACHE_STORE=database
DB_CACHE_CONNECTION=supabase
SESSION_DRIVER=database
SESSION_CONNECTION=supabase
QUEUE_CONNECTION=database
DB_QUEUE_CONNECTION=supabase
CLOUDFLARE_SCHEDULER_SECRET=<strong random shared secret>
CLOUDFLARE_SCHEDULER_MAX_SKEW=300
CLOUDFLARE_SCHEDULER_QUEUE_MAX_JOBS=5
CLOUDFLARE_SCHEDULER_QUEUE_TIMEOUT=20
```

## Cloudflare Worker secrets

Set these as Worker secrets, never as source-controlled values:

```text
RENDER_APP_URL=https://your-service.onrender.com
CLOUDFLARE_SCHEDULER_SECRET=<same value as Render>
```

The Worker does not need Supabase, Firebase, Gmail, UPI, or Laravel application secrets.

## Deploy Worker

From `cloudflare-worker/`:

```bash
npm install
npx wrangler login
npx wrangler secret put RENDER_APP_URL
npx wrangler secret put CLOUDFLARE_SCHEDULER_SECRET
npx wrangler deploy
```

Cron schedules are defined in `wrangler.jsonc` and use UTC.

## Important limitation

This profile is designed for a Free-oriented deployment and low/moderate queue volume. The queue drain is intentionally bounded. If merchant webhook traffic becomes high enough that the queue grows continuously, move to a dedicated always-on worker/queue service rather than increasing the synchronous HTTP scheduler duration indefinitely.

Likewise, Cloudflare's Free Workers plan has a 10 ms CPU-time limit per invocation, so the Worker performs only a signed HTTP request; all Laravel/Gmail/database work remains on Render/Supabase.
