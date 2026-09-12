<?php

namespace App\Services;

use App\Jobs\SendWebhookJob;
use App\Models\ApiUser;
use App\Models\Order;
use App\Models\PaymentLink;
use App\Models\UsedUtr;
use App\Models\Webhook;
use App\Services\PaymentLinkAnalyticsService;
use App\Enums\OrderStatus;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ImapVerificationService
{
    public const MAX_EMAILS = 25;
    public const LOOKBACK_DAYS = 2;

    /**
     * Verify pending payments using the merchant's Gmail mailbox.
     *
     * Security properties:
     * - Gmail App Password is read through Laravel's encrypted model cast.
     * - TLS certificate validation is enabled (no novalidate-cert).
     * - UTR is required; synthetic/fallback UTRs are never generated.
     * - A UTR is unique within a merchant scope.
     * - Order success + UTR reservation happen atomically.
     */
    public function verifyPayments(ApiUser $apiUser): array
    {
        if (!function_exists('imap_open')) {
            Log::error('IMAP extension missing.');
            return ['status' => 'error', 'message' => 'IMAP extension not installed.'];
        }

        if ($apiUser->status !== 'active' || ($apiUser->expires_at && $apiUser->expires_at->isPast())) {
            return ['status' => 'error', 'message' => 'API Key is suspended or expired.'];
        }

        if (!$apiUser->gmail_user || !$apiUser->gmail_pass) {
            return ['status' => 'error', 'message' => 'Gmail IMAP credentials are not configured.'];
        }

        // IMPORTANT: certificate validation is deliberately enabled.
        $server = '{imap.gmail.com:993/imap/ssl}INBOX';
        $inbox = @imap_open($server, $apiUser->gmail_user, $apiUser->gmail_pass, 0, 1, [
            'DISABLE_AUTHENTICATOR' => 'GSSAPI',
        ]);

        if (!$inbox) {
            $error = imap_last_error() ?: 'Unknown IMAP connection error.';
            Log::warning('IMAP connection failed', ['merchant_id' => $apiUser->user_id, 'error' => $error]);
            return ['status' => 'error', 'message' => 'Failed to connect to Gmail IMAP.'];
        }

        $debug = [
            'emails_found' => 0,
            'parsed_emails' => 0,
            'verified_orders' => [],
            'skipped_without_utr' => 0,
            'skipped_without_amount' => 0,
            'duplicates' => 0,
        ];

        try {
            $since = now()->subDays(self::LOOKBACK_DAYS)->format('d-M-Y');
            $emailNumbers = @imap_search($inbox, 'SINCE "' . $since . '"', SE_UID) ?: [];
            rsort($emailNumbers);
            $emailNumbers = array_slice($emailNumbers, 0, self::MAX_EMAILS);
            $debug['emails_found'] = count($emailNumbers);

            foreach ($emailNumbers as $uid) {
                $messageNumber = @imap_msgno($inbox, $uid);
                if (!$messageNumber) {
                    continue;
                }

                $parsed = $this->parseEmail($inbox, $messageNumber);
                if (!$parsed) {
                    continue;
                }

                $debug['parsed_emails']++;

                if ($parsed['amount_paise'] === null) {
                    $debug['skipped_without_amount']++;
                    continue;
                }

                if (!$parsed['utr']) {
                    // Never manufacture a UTR. Amount-only matching is unsafe.
                    $debug['skipped_without_utr']++;
                    continue;
                }

                $result = $this->claimPayment($apiUser, $parsed);
                if (is_array($result) && ($result['status'] ?? null) === 'verified') {
                    $debug['verified_orders'][] = $result['order_id'];
                } elseif ($result === 'duplicate') {
                    $debug['duplicates']++;
                }
            }
        } finally {
            @imap_close($inbox);
        }

        return [
            'status' => 'success',
            'message' => 'IMAP sync completed.',
            'debug' => $debug,
        ];
    }

    private function claimPayment(ApiUser $apiUser, array $payment): string
    {
        $verifiedOrderId = null;

        try {
            DB::transaction(function () use ($apiUser, $payment, &$verifiedOrderId) {
                $order = Order::query()
                    ->where('user_id', $apiUser->user_id)
                    ->where('status', OrderStatus::PENDING->value)
                    ->where('amount', $payment['amount_paise'])
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '>', now())
                    ->where('created_at', '<=', $payment['email_time'] ?? now())
                    ->orderBy('created_at')
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    return;
                }

                // Merchant-scoped uniqueness is enforced by the DB constraint.
                try {
                    UsedUtr::create([
                        'merchant_id' => $apiUser->user_id,
                        'api_key' => $apiUser->api_key,
                        'utr' => $payment['utr'],
                        'transaction_id' => $payment['transaction_id'],
                        'order_id' => $order->order_id,
                        'amount' => $payment['amount_paise'],
                        'used_at' => now(),
                    ]);
                } catch (QueryException $e) {
                    if ($this->isDuplicateConstraint($e)) {
                        throw new DuplicateUtrException();
                    }
                    throw $e;
                }

                $order->forceFill([
                    'status' => OrderStatus::SUCCESS->value,
                    'utr' => $payment['utr'],
                    'transaction_id' => $payment['transaction_id'],
                    'sender_name' => $payment['sender_name'],
                    'payment_time' => ($payment['email_time'] ?? now())->format('d-m-Y H:i:s'),
                ])->save();

                if ($order->slug) {
                    // Payment links are reusable. The successful order is the payment
                    // record; the link itself must remain active unless the merchant
                    // explicitly disables or expires it.
                    app(PaymentLinkAnalyticsService::class)->recordForOrder(
                        $order,
                        PaymentLinkAnalyticsService::PAYMENT_SUCCESS,
                        request(),
                    );
                }

                $verifiedOrderId = $order->order_id;
            });
        } catch (DuplicateUtrException) {
            return 'duplicate';
        }

        if ($verifiedOrderId) {
            $order = Order::where('order_id', $verifiedOrderId)->first();
            if ($order) {
                Webhook::where('user_id', $apiUser->user_id)
                    ->where('is_active', true)
                    ->get()
                    ->each(fn (Webhook $webhook) => SendWebhookJob::dispatch($webhook, $order, $order->webhook_event_id)->afterCommit());
            }
            return ['status' => 'verified', 'order_id' => $verifiedOrderId];
        }

        return 'unmatched';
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

        $senderName = null;
        if (!empty($header->from[0]->personal)) {
            $senderName = trim((string) $header->from[0]->personal);
        }

        $emailTime = null;
        if (!empty($header->date)) {
            try {
                $emailTime = \Illuminate\Support\Carbon::parse($header->date);
            } catch (\Throwable) {
                $emailTime = now();
            }
        }

        return [
            'amount_paise' => $amount,
            'utr' => $utr ? trim($utr) : null,
            'transaction_id' => $transactionId ? strtoupper(trim($transactionId)) : null,
            'sender_name' => $senderName ?: 'UPI User',
            'email_time' => $emailTime ?: now(),
            'order_id' => null,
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
            '/(?:amount|payment|paid|received|credited|credit)\D{0,30}(?:₹|INR|Rs\.?)[\s]*([0-9]{1,7}(?:,[0-9]{3})*(?:\.[0-9]{1,2})?)/i',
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

    private function isDuplicateConstraint(QueryException $e): bool
    {
        $message = strtolower($e->getMessage());
        return str_contains($message, 'unique')
            || str_contains($message, 'duplicate')
            || str_contains($message, 'constraint');
    }
}

class DuplicateUtrException extends \RuntimeException {}
