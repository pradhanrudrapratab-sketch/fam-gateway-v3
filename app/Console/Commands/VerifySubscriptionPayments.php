<?php

namespace App\Console\Commands;

use App\Enums\SubscriptionPaymentStatus;
use App\Models\SubscriptionPayment;
use App\Services\Subscription\SubscriptionPaymentService;
use Illuminate\Console\Command;

class VerifySubscriptionPayments extends Command
{
    protected $signature = 'subscription:verify {--payment= : Verify one subscription payment ID}';
    protected $description = 'Verify pending ₹299 subscription payments through the admin Gmail mailbox';

    public function handle(SubscriptionPaymentService $service): int
    {
        $query = SubscriptionPayment::query()
            ->where('status', SubscriptionPaymentStatus::PENDING->value)
            ->where('expires_at', '>', now())
            ->orderBy('created_at');

        if ($this->option('payment')) {
            $query->where('payment_id', $this->option('payment'));
        }

        $payments = $query->limit(25)->get();

        if ($payments->isEmpty()) {
            $this->info('No pending subscription payments found.');
            return self::SUCCESS;
        }

        foreach ($payments as $payment) {
            $this->line("Checking {$payment->payment_id}...");
            $result = $service->verifyPending($payment);

            $this->line('  ' . ($result['status'] ?? 'unknown') . (!empty($result['message']) ? ': ' . $result['message'] : ''));
        }

        return self::SUCCESS;
    }
}
