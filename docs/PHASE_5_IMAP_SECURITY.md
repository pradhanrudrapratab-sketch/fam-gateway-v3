# Phase 5 — Hardened IMAP Verification

Phase 5 hardens Gmail-based payment verification without moving subscription payment verification into this phase.

## Security guarantees

- Gmail App Passwords are encrypted at rest using Laravel's encrypted model cast.
- Existing plaintext App Passwords are encrypted by the Phase 5 migration.
- Production IMAP uses `{imap.gmail.com:993/imap/ssl}INBOX`; `/novalidate-cert` is forbidden.
- Verification never fabricates a UTR when an email does not contain one.
- A payment requires an exact integer-paise amount and a real UTR.
- UTR uniqueness is scoped to the merchant (`merchant_id + utr`).
- Order success and UTR reservation occur in one database transaction with a locked pending order.
- Only unexpired pending orders can be marked successful.
- Gmail raw message bodies are not logged.
- IMAP verification is throttled with an atomic per-merchant cache lock.

## Matching flow

```text
API verify request
  -> 10-second merchant throttle
  -> Gmail IMAP over validated TLS
  -> parse amount + UTR + transaction ID + sender + email time
  -> reject missing UTR / amount
  -> exact merchant + amount + pending + unexpired order
  -> DB transaction + row lock
  -> reserve merchant-scoped UTR
  -> mark order success
  -> mark payment link paid
  -> dispatch webhook jobs
```

## Configuration

```env
IMAP_HOST=imap.gmail.com
IMAP_PORT=993
IMAP_PROTOCOL=ssl
IMAP_VALIDATE_TLS=true
IMAP_LOOKBACK_DAYS=2
IMAP_MAX_EMAILS=25
```

## Important limitation

Gmail notification formats can vary. The parser intentionally prefers refusing an ambiguous email over falsely marking an order paid. A queue/background verifier can be added in a later phase for scale.
