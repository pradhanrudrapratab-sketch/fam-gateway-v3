<?php

namespace App\Console\Commands;

use App\Services\Membership\MembershipService;
use Illuminate\Console\Command;

class SyncMemberships extends Command
{
    protected $signature = 'membership:sync';
    protected $description = 'Synchronize stored trial and premium membership statuses.';

    public function handle(MembershipService $membership): int
    {
        $count = $membership->syncAll();
        $this->info("Synchronized {$count} user membership(s).");

        return self::SUCCESS;
    }
}
