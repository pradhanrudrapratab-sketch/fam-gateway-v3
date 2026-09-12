<?php

namespace App\Console\Commands;

use App\Services\Database\HybridDatabase;
use Illuminate\Console\Command;

class SyncLocalDatabase extends Command
{
    protected $signature = 'db:sync-local
                            {table? : Sync only one table}
                            {--chunk=500 : Rows per cloud fetch}';

    protected $description = 'Pull the Supabase database into the local SQLite read cache';

    public function handle(HybridDatabase $database): int
    {
        $table = $this->argument('table');
        $chunk = max(50, (int) $this->option('chunk'));

        $this->info('Supabase → SQLite cache sync started.');

        if ($table) {
            $rows = $database->syncTable($table, $chunk);
            $this->info("{$table}: {$rows} rows synced.");
            return self::SUCCESS;
        }

        $result = $database->syncAll();
        $failed = 0;

        foreach ($result as $name => $rows) {
            if ($rows === false) {
                $this->error("{$name}: FAILED");
                $failed++;
                continue;
            }

            $this->line("{$name}: {$rows} rows");
        }

        $this->newLine();
        $failed === 0
            ? $this->info('Local SQLite cache is synchronized.')
            : $this->warn("Sync finished with {$failed} failed table(s).");

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
