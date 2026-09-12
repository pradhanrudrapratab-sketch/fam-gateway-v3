<?php

namespace Tests\Feature\Production;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Phase12ProductionTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_ok_when_database_is_available(): void
    {
        DB::connection()->select('select 1');

        $this->getJson('/healthz')
            ->assertOk()
            ->assertJsonPath('status', 'ok');
    }

    public function test_security_headers_are_present(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_profile_legacy_alias_remains_available(): void
    {
        $user = \App\Models\User::factory()->create();

        $this->actingAs($user)->get('/profile')->assertOk();
    }
}
