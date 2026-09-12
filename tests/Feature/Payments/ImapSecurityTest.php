<?php

namespace Tests\Feature\Payments;

use App\Models\ApiUser;
use App\Models\UsedUtr;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ImapSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_gmail_app_password_is_encrypted_at_rest(): void
    {
        $user = \App\Models\User::factory()->create();
        $plaintext = 'abcd-efgh-ijkl-mnop';

        $apiUser = ApiUser::create([
            'user_id' => $user->id,
            'api_key' => 'FAM_LIVE_sk_' . str_repeat('z', 32),
            'gmail_user' => 'merchant@example.com',
            'gmail_pass' => $plaintext,
            'status' => 'active',
        ]);

        $stored = DB::table('api_users')->where('id', $apiUser->id)->value('gmail_pass');

        $this->assertNotSame($plaintext, $stored);
        $this->assertSame($plaintext, $apiUser->fresh()->gmail_pass);
    }

    public function test_used_utr_is_scoped_to_merchant(): void
    {
        UsedUtr::create([
            'merchant_id' => 10,
            'api_key' => 'key-a',
            'utr' => '123456789012',
            'amount' => 10001,
            'used_at' => now(),
        ]);

        UsedUtr::create([
            'merchant_id' => 11,
            'api_key' => 'key-b',
            'utr' => '123456789012',
            'amount' => 10001,
            'used_at' => now(),
        ]);

        $this->assertSame(2, UsedUtr::where('utr', '123456789012')->count());
        $this->assertSame(1, UsedUtr::where('merchant_id', 10)->where('utr', '123456789012')->count());
        $this->assertSame(1, UsedUtr::where('merchant_id', 11)->where('utr', '123456789012')->count());
    }
}
