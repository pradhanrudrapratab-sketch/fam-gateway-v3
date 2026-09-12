# Phase 10 — Landing Page CMS

Phase 10 adds an authenticated Super Admin CMS for the public landing page.

## Editable areas
- Header: logo URL, brand name, badge, CTA and four navigation items
- Contact: title, description, email, Telegram, Instagram, WhatsApp and optional custom contact
- Footer: copy, copyright, three links and three social links

## Storage
`website_settings` is persistent in Supabase PostgreSQL. SQLite is only a disposable Render cache.

Writes use `HybridDatabase`, so Supabase is updated first and the local cache table is synchronized after each setting write. Reads prefer SQLite and fall back to defaults if the cache is unavailable.

## Render compatibility
No uploaded files or local persistent storage are required. Logo is stored as an external URL. Render's ephemeral filesystem is therefore not used for CMS state.

## Routes
- `GET /` — public landing page
- `GET /admin/landing-page` — admin editor
- `PUT /admin/landing-page` — save CMS settings

## Security
- Admin middleware protects the editor.
- All fields are validated.
- Link values are limited to `http(s)`, `mailto:`, `tel:`, relative `/`, or `#` targets.
- No HTML/Blade is accepted as CMS content. Blade escaping remains enabled.
