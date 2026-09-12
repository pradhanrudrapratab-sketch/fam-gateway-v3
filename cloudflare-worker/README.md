# Fam Gateway Cloudflare Scheduler

This Worker replaces the paid Render Background Worker and Render Cron services for the Free-oriented deployment.

## What it does

- Every 5 minutes: asks Laravel to verify pending ₹299 subscription payments and drain a small batch of the persistent Supabase-backed queue.
- Every hour: asks Laravel to synchronize membership state and drain a small queue batch.
- Uses a timestamped HMAC-SHA256 signature for every Laravel scheduler request.
- Stores no database, Gmail, Firebase, Supabase, or payment credentials.

Cloudflare Cron Triggers run in UTC.

## Required secrets

```text
RENDER_APP_URL=https://your-render-service.onrender.com
CLOUDFLARE_SCHEDULER_SECRET=<same strong random secret configured in Render>
```

Set both as Worker secrets. Do not put the secret in source control.

## Deploy

From this directory:

```bash
npm install
npx wrangler login
npx wrangler secret put RENDER_APP_URL
npx wrangler secret put CLOUDFLARE_SCHEDULER_SECRET
npx wrangler deploy
```

The Cron Triggers are defined in `wrangler.jsonc` and are UTC schedules.

## Render requirements

Render only needs the web service. Set:

```env
QUEUE_CONNECTION=database
DB_QUEUE_CONNECTION=supabase
CLOUDFLARE_SCHEDULER_SECRET=<same value as Cloudflare>
```

The Laravel `/internal/scheduler` endpoint is not usable without the timestamped HMAC signature.

## Manual test

After deployment, the Worker's normal POST endpoint can trigger the frequent task. It is still protected because the Worker signs the request to Laravel. The Worker URL itself should not be advertised as an application API.
