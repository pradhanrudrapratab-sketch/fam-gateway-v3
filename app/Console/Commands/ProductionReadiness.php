<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ProductionReadiness extends Command
{
    protected $signature = 'production:check';
    protected $description = 'Run a non-destructive production readiness audit.';

    public function handle(): int
    {
        $failed = 0;

        $this->check('APP_ENV is production', app()->environment('production'), $failed);
        $this->check('APP_DEBUG is disabled', !config('app.debug'), $failed);
        $this->check('APP_KEY is configured', (string) config('app.key') !== '', $failed);
        $this->check('Supabase database connection is reachable', $this->databaseIsReachable(), $failed);
        $this->check('PHP IMAP extension is installed', function_exists('imap_open'), $failed);
        $this->check('PHP PostgreSQL PDO driver is installed', in_array('pgsql', PDO::getAvailableDrivers(), true), $failed);
        $this->check('HTTPS URL is configured', str_starts_with((string) config('app.url'), 'https://'), $failed);
        $this->check('Firebase server configuration is present', (string) env('FIREBASE_PROJECT_ID') !== '' && (string) env('FIREBASE_CLIENT_EMAIL') !== '' && (string) env('FIREBASE_PRIVATE_KEY') !== '', $failed);
        $this->check('Subscription UPI/Gmail configuration is present', (string) config('famgateway.subscription.upi_id') !== '' && (string) config('famgateway.subscription.gmail_user') !== '' && (string) config('famgateway.subscription.gmail_app_password') !== '', $failed);

        if ($failed > 0) {
            $this->error("Production readiness failed: {$failed} check(s) need attention.");
            return self::FAILURE;
        }

        $this->info('Production readiness checks passed.');
        return self::SUCCESS;
    }

    private function databaseIsReachable(): bool
    {
        try {
            DB::connection()->select('select 1');
            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    private function check(string $label, bool $ok, int &$failed): void
    {
        if ($ok) {
            $this->info("✓ {$label}");
            return;
        }

        $this->error("✗ {$label}");
        $failed++;
    }
}
