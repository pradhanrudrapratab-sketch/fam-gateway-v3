<?php

namespace App\Services\Subscription;

use App\Enums\SubscriptionPaymentStatus;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Services\Membership\MembershipService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class SubscriptionPaymentService
{
    public const AMOUNT_PAISE = 29900;
    public const DURATION_DAYS = 30;

    public function create(User $user): SubscriptionPayment
    {
        if ($user->is_admin) {
            throw new RuntimeException('Administrators do not need a subscription.');
        }

        $this->expirePendingForUser($user);

        return DB::transaction(function () use ($user) {
            // Keep one live checkout per user. This prevents an accidental second
            // session from competing for the same ₹299 Gmail notification.
            SubscriptionPayment::query()
                ->where('user_id', $user->id)
                ->where('status', SubscriptionPaymentStatus::PENDING->value)
                ->update(['status' => SubscriptionPaymentStatus::EXPIRED->value]);

            $payment = SubscriptionPayment::create([
                'user_id' => $user->id,
                'payment_id' => $this->generatePaymentId(),
                'public_token' => 'sub_' . Str::random(64),
                'amount' => self::AMOUNT_PAISE,
                'status' => SubscriptionPaymentStatus::PENDING->value,
                'expires_at' => now()->addMinutes((int) config('famgateway.subscription.payment_expiry_minutes', 15)),
            ]);

            return $payment;
        });
    }

    public function expirePendingForUser(User $user): int
    {
        return SubscriptionPayment::query()
            ->where('user_id', $user->id)
            ->where('status', SubscriptionPaymentStatus::PENDING->value)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->update(['status' => SubscriptionPaymentStatus::EXPIRED->value]);
    }

    public function upiUrl(SubscriptionPayment $payment): string
    {
        $upiId = (string) config('famgateway.subscription.upi_id');
        if ($upiId === '') {
            throw new RuntimeException('Subscription UPI ID is not configured.');
        }

        return 'upi://pay?pa=' . rawurlencode($upiId)
            . '&pn=' . rawurlencode('Fam Gateway')
            . '&tr=' . rawurlencode($payment->payment_id)
            . '&am=299.00';
    }

    public function verifyPending(SubscriptionPayment $payment): array
    {
        $payment->refresh();

        if ($payment->status === SubscriptionPaymentStatus::VERIFIED->value) {
            return ['status' => 'verified', 'payment' => $payment];
        }

        if (!$payment->isPending()) {
            if ($payment->status === SubscriptionPaymentStatus::PENDING->value) {
                $payment->update(['status' => SubscriptionPaymentStatus::EXPIRED->value]);
            }

            return ['status' => 'expired', 'payment' => $payment->fresh()];
        }

        if (!function_exists('imap_open')) {
            Log::error('Subscription IMAP extension missing.');
            return ['status' => 'error', 'message' => 'IMAP extension not installed.'];
        }

        $gmailUser = (string) config('famgateway.subscription.gmail_user');
        $gmailPassword = (string) config('famgateway.subscription.gmail_app_password');
        if ($gmailUser === '' || $gmailPassword === '') {
            return ['status' => 'error', 'message' => 'Subscription verification is not configured.'];
        }

        $host = (string) config('famgateway.subscription.imap_host', 'imap.gmail.com');
        $port = (int) config('famgateway.subscription.imap_port', 993);
        $validateTls = (bool) config('famgateway.subscription.imap_validate_tls', true);
        $mailbox = sprintf('{%s:%d/imap/ssl%s}INBOX', $host, $port, $validateTls ? '' : '/novalidate-cert');

        $inbox = @imap_open($mailbox, $gmailUser, $gmailPassword, 0, 1, [
            'DISABLE_AUTHENTICATOR' => 'GSSAPI',
        ]);

        if (!$inbox) {
            Log::warning('Subscription IMAP connection failed', [
                'error' => imap_last_error() ?: 'Unknown IMAP error',
            ]);
            return ['status' => 'error', 'message' => 'Failed to connect to subscription Gmail.'];
        }

        try {
            $since = $payment->created_at->copy()->subMinutes(2)->format('d-M-Y');
            $uids = @imap_search($inbox, 'SINCE "' . $since . '"', SE_UID) ?: [];
            rsort($uids);
            $uids = array_slice($uids, 0, (int) config('famgateway.subscription.imap_max_emails', 25));

            foreach ($uids as $uid) {
                $messageNumber = @imap_msgno($inbox, $uid);
                if (!$messageNumber) {
                    continue;
                }

                $parsed = $this->parseEmail($inbox, $messageNumber);
                if (!$parsed || $parsed['amount_paise'] !== self::AMOUNT_PAISE || !$parsed['utr']) {
                    continue;
                }

                $emailTime = $parsed['email_time'];
                if ($emailTime->lt($payment->created_at->copy()->subMinutes(2))) {
                    continue;
                }

                if ($emailTime->gt(now()->addMinutes(5))) {
                    continue;
                }

                $result = $this->claim($payment, $parsed);
                if ($result['status'] === 'verified') {
                    return $result;
                }
                if ($result['status'] === 'duplicate') {
                    return ['status' => 'error', 'message' => 'This UTR has already been used.'];
                }
            }
        } finally {
            @imap_close($inbox);
        }

        return ['status' => 'pending', 'message' => 'Payment not found yet. If you have just paid, wait a few seconds and try again.', 'payment' => $payment->fresh()];
    }

    private function claim(SubscriptionPayment $payment, array $parsed): array
    {
        try {
            return DB::transaction(function () use ($payment, $parsed) {
                $locked = SubscriptionPayment::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

                if ($locked->status === SubscriptionPaymentStatus::VERIFIED->value) {
                    return ['status' => 'verified', 'payment' => $locked];
                }

                if (!$locked->isPending()) {
                    return ['status' => 'expired', 'payment' => $locked];
                }

                $duplicate = SubscriptionPayment::query()
                    ->where('utr', $parsed['utr'])
                    ->where('id', '<>', $locked->id)
                    ->exists();

                if ($duplicate) {
                    return ['status' => 'duplicate'];
                }

                $locked->forceFill([
                    'status' => SubscriptionPaymentStatus::VERIFIED->value,
                    'utr' => $parsed['utr'],
                    'transaction_id' => $parsed['transaction_id'],
                    'sender_name' => $parsed['sender_name'],
                    'payment_time' => $parsed['email_time'],
                    'verified_at' => now(),
                ])->save();

                $user = User::query()->whereKey($locked->user_id)->lockForUpdate()->firstOrFail();
                app(MembershipService::class)->activatePremium($user, now());

                return ['status' => 'verified', 'payment' => $locked->fresh(), 'user' => $user->fresh()];
            });
        } catch (QueryException $e) {
            if (str_contains(strtolower($e->getMessage()), 'unique')) {
                return ['status' => 'duplicate'];
            }
            throw $e;
        }
    }

    private function parseEmail($inbox, int $messageNumber): ?array
    {
        $header = @imap_headerinfo($inbox, $messageNumber);
        $structure = @imap_fetchstructure($inbox, $messageNumber);
        if (!$header || !$structure) {
            return null;
        }

        $body = $this->extractBody($inbox, $messageNumber, $structure);
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($body)));
        $text = str_replace(["\xc2\xa0", "\xe2\x80\x8b"], [' ', ''], $text);

        $amount = $this->parseAmount($text);
        $utr = $this->firstMatch($text, [
            '/\bUTR\s*(?:No\.?|Number|ID|#)?\s*[:\-]?\s*(\d{10,22})\b/i',
            '/\bUPI\s+Ref(?:erence)?\s*(?:No\.?|ID|#)?\s*[:\-]?\s*(\d{10,22})\b/i',
            '/\bRRN\s*(?:No\.?|ID|#)?\s*[:\-]?\s*(\d{10,22})\b/i',
        ]);

        $transactionId = $this->firstMatch($text, [
            '/\btransaction\s+id\s*[:\-]?\s*([A-Z0-9][A-Z0-9\-_]{5,40})\b/i',
            '/\btxn(?:\s+id)?\s*[:\-]?\s*([A-Z0-9][A-Z0-9\-_]{5,40})\b/i',
            '/\b(FMP[A-Z0-9]{5,30})\b/i',
        ]);

        $senderName = !empty($header->from[0]->personal)
            ? trim((string) $header->from[0]->personal)
            : 'UPI User';

        try {
            $emailTime = !empty($header->date) ? Carbon::parse($header->date) : now();
        } catch (\Throwable) {
            $emailTime = now();
        }

        return [
            'amount_paise' => $amount,
            'utr' => $utr ? trim($utr) : null,
            'transaction_id' => $transactionId ? strtoupper(trim($transactionId)) : null,
            'sender_name' => $senderName ?: 'UPI User',
            'email_time' => $emailTime,
        ];
    }

    private function extractBody($inbox, int $messageNumber, object $structure): string
    {
        if (!empty($structure->parts)) {
            foreach ($structure->parts as $index => $part) {
                $subtype = strtoupper($part->subtype ?? '');
                if (!in_array($subtype, ['PLAIN', 'HTML'], true)) {
                    continue;
                }

                $body = @imap_fetchbody($inbox, $messageNumber, $index + 1);
                return $this->decodeBody($body, (int) ($part->encoding ?? 0));
            }
        }

        return $this->decodeBody(@imap_body($inbox, $messageNumber), (int) ($structure->encoding ?? 0));
    }

    private function decodeBody(string|false $body, int $encoding): string
    {
        if ($body === false) {
            return '';
        }

        return match ($encoding) {
            3 => base64_decode($body, true) ?: '',
            4 => quoted_printable_decode($body),
            default => $body,
        };
    }

    private function parseAmount(string $text): ?int
    {
        $patterns = [
            '/(?:amount|payment|paid|received|credited|credit)\D{0,30}(?:₹|INR|Rs\.?)\s*([0-9]{1,7}(?:,[0-9]{3})*(?:\.[0-9]{1,2})?)/i',
            '/(?:₹|INR|Rs\.?)\s*([0-9]{1,7}(?:,[0-9]{3})*(?:\.[0-9]{1,2})?)/i',
            '/\b([0-9]{1,7}(?:,[0-9]{3})*\.\d{2})\s*(?:₹|INR|Rs\.?)\b/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                $numeric = str_replace(',', '', $matches[1]);
                if (is_numeric($numeric)) {
                    return (int) round(((float) $numeric) * 100);
                }
            }
        }

        return null;
    }

    private function firstMatch(string $text, array $patterns): ?string
    {
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                return $matches[1] ?? null;
            }
        }

        return null;
    }

    private function generatePaymentId(): string
    {
        do {
            $id = 'FAMSUB' . now()->format('YmdHis') . strtoupper(Str::random(6));
        } while (SubscriptionPayment::where('payment_id', $id)->exists());

        return $id;
    }
}
