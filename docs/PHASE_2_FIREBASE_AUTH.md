# Phase 2 — Firebase Authentication

Phase 2 replaces Laravel's application-level password/Google OAuth flow with Firebase Authentication while retaining Laravel sessions for server-side authorization.

## Supported sign-in methods

- Email/password sign-up
- Email/password sign-in
- Google sign-in
- Firebase password reset email

## Authentication flow

1. Firebase authenticates the browser.
2. Browser obtains a Firebase ID token.
3. Browser POSTs the ID token to `POST /auth/firebase`.
4. Laravel validates the JWT signature against Google's Secure Token certificates and checks issuer, audience, subject, expiry and issued-at claims.
5. Laravel finds the local user by `firebase_uid`, or links an existing account with the same email.
6. Laravel creates its normal session and redirects to the dashboard.

## Database changes

`users.firebase_uid` is a unique nullable identifier. `users.avatar` stores the Firebase profile photo when supplied. `users.password` is nullable because Firebase owns the password for new accounts.

Existing accounts are linkable by verified Firebase email on first Firebase login.

## Environment

Server-side values:

- `FIREBASE_PROJECT_ID`
- `FIREBASE_CLIENT_EMAIL`
- `FIREBASE_PRIVATE_KEY`

Browser Firebase configuration:

- `FIREBASE_API_KEY`
- `FIREBASE_AUTH_DOMAIN`
- `FIREBASE_STORAGE_BUCKET`
- `FIREBASE_MESSAGING_SENDER_ID`
- `FIREBASE_APP_ID`

Firebase web configuration values are not secrets. Server credentials must never be committed to Git.

## Phase 2 design decision

Firebase is the identity provider. Laravel sessions remain the authorization/session layer for Blade pages. Supabase remains the database source of truth and SQLite remains the local cache from Phase 1.

The legacy Socialite/Breeze login and registration routes are no longer used.
