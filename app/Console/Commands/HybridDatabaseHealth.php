<?php

namespace App\Console\Commands;

use App\Services\Database\HybridDatabase;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class HybridDatabaseHealth extends Command
{
    protected $signature = 'db:hybrid-health';
    protected $description = 'Check Supabase and local SQLite connectivity';

    public function handle(HybridDatabase $database): int
    {
        $this->check('SQLite', fn () => $database->local()->select('select 1'));
        $this->check('Supabase', fn () => $database->cloud()->select('select 1'));

        return self::SUCCESS;
    }

    private function check(string $name, callable $callback): void
    {
        try {
            $callback();
            $this->info("✓ {$name}: connected");
        } catch (\Throwable $e) {
            $this->error("✗ {$name}: {$e->getMessage()}");
        }
    }
}
