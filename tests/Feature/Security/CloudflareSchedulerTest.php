<?php

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CloudflareSchedulerTest extends TestCase
{
    use RefreshDatabase;

    public function test_scheduler_rejects_missing_signature(): void
    {
        config(['famgateway.scheduler.secret' => 'test-secret']);

        $response = $this->postJson('/internal/scheduler', [], [
            'X-Fam-Scheduler-Task' => 'frequent',
            'X-Fam-Scheduler-Timestamp' => (string) now()->timestamp,
        ]);

        $response->assertUnauthorized();
    }

    public function test_scheduler_accepts_valid_timestamped_hmac(): void
    {
        config(['famgateway.scheduler.secret' => 'test-secret']);
        Cache::shouldReceive('lock')->andReturn(new class {
            public function get(): bool { return true; }
            public function release(): void {}
        });

        Artisan::shouldReceive('call')->twice()->andReturn(0);
        Artisan::shouldReceive('output')->twice()->andReturn('ok');

        $timestamp = (string) now()->timestamp;
        $signature = hash_hmac('sha256', $timestamp . '.frequent', 'test-secret');

        $response = $this->postJson('/internal/scheduler', [], [
            'X-Fam-Scheduler-Task' => 'frequent',
            'X-Fam-Scheduler-Timestamp' => $timestamp,
            'X-Fam-Scheduler-Signature' => $signature,
        ]);

        $response->assertOk()->assertJsonPath('status', 'ok');
    }
}
