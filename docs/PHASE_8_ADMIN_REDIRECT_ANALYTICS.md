# Phase 8 — Admin Panel + Redirect Analytics

## Implemented

- Added a dedicated admin Redirect Analytics dashboard.
- Added `payment_link_events` for privacy-conscious analytics events.
- Tracks public payment-link views, checkout creation, verified payment success, and post-payment redirects.
- Visitor IP and user-agent values are stored only as keyed HMAC-SHA256 hashes; raw IP addresses are not persisted.
- Referrer is truncated to a safe 2048-character maximum.
- Added a guarded `/redirect/{publicToken}` endpoint for successful-payment redirects.
- Redirect endpoint refuses pending/expired/failed orders and only redirects to the order's stored HTTPS/HTTP merchant URL.
- Payment-link redirect clicks are counted before the external redirect occurs.
- Admin analytics supports 7/30/90/365-day windows.
- Top links are ranked by visits and show checkout, success and redirect counts.
- Recent redirect activity is visible to admins.
- Phase 7 reusable payment links are preserved: successful payments no longer mark the underlying link as `paid`.
- Migration normalizes any legacy `paid` payment-link rows back to `active`.

## Security / privacy rules

- Analytics is admin-only.
- Public customers cannot access analytics.
- No raw IP address is stored.
- The redirect endpoint requires a high-entropy public payment token and a successful order.
- Merchant redirect URLs remain validated when payment links/orders are created.
- Redirect analytics never controls payment success; it is observational only.
