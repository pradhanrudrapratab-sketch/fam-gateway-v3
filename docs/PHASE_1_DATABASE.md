# Fam Gateway v3 — Phase 1 Database Architecture

## Source of truth

Supabase PostgreSQL is authoritative. Production business writes must land in Supabase first.

## Local cache

`database/database.sqlite` is a local read cache. It is intentionally disposable and must never be treated as the authoritative database.

## Hybrid service

`App\\Services\\Database\\HybridDatabase` provides the Phase 1 foundation:

- `read()` → SQLite
- `insert()` / `update()` / `delete()` → Supabase, then refresh the affected table into SQLite
- `syncTable()` → full Supabase → SQLite table pull
- `syncAll()` → pulls application tables while excluding runtime/framework tables

New Phase 2+ business code should use this service rather than assuming the default connection is the source of truth.

## Commands

```bash
php artisan db:hybrid-health
php artisan migrate --database=sqlite --force
php artisan migrate --database=supabase --force
php artisan db:sync-local
php artisan db:sync-local users
```

Run Supabase migrations before the first sync. The SQLite schema must be created locally as well.

## Render

The SQLite file is disposable on Render. On every deploy/restart, the app must be able to rebuild its local cache from Supabase. Do not store unique production data only in SQLite.

## Credentials

Never commit `.env`, Supabase service-role credentials, database passwords, or Firebase private keys.
