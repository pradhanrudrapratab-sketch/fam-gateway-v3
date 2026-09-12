<?php

return [
    'scheduler' => [
        'secret' => env('CLOUDFLARE_SCHEDULER_SECRET'),
        'max_skew_seconds' => max(30, (int) env('CLOUDFLARE_SCHEDULER_MAX_SKEW', 300)),
        'queue_max_jobs' => max(1, min(20, (int) env('CLOUDFLARE_SCHEDULER_QUEUE_MAX_JOBS', 5))),
        'queue_timeout' => max(5, min(55, (int) env('CLOUDFLARE_SCHEDULER_QUEUE_TIMEOUT', 20))),
    ],

    'subscription' => [
        'amount_paise' => 29900,
        'duration_days' => 30,
        'payment_expiry_minutes' => 15,

        // These are server-side secrets/configuration. Never expose the
        // Gmail app password to the browser or store it in source control.
        'upi_id' => env('SUBSCRIPTION_UPI_ID'),
        'gmail_user' => env('SUBSCRIPTION_GMAIL_USER'),
        'gmail_app_password' => env('SUBSCRIPTION_GMAIL_APP_PASSWORD'),

        'imap_host' => env('SUBSCRIPTION_IMAP_HOST', env('IMAP_HOST', 'imap.gmail.com')),
        'imap_port' => (int) env('SUBSCRIPTION_IMAP_PORT', env('IMAP_PORT', 993)),
        'imap_validate_tls' => filter_var(
            env('SUBSCRIPTION_IMAP_VALIDATE_TLS', env('IMAP_VALIDATE_TLS', true)),
            FILTER_VALIDATE_BOOL
        ),
        'imap_lookback_days' => max(1, (int) env('SUBSCRIPTION_IMAP_LOOKBACK_DAYS', 2)),
        'imap_max_emails' => max(1, (int) env('SUBSCRIPTION_IMAP_MAX_EMAILS', 25)),
    ],
];
