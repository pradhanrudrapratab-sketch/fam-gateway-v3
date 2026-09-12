<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Encrypted Laravel values are longer than a normal VARCHAR(255).
        Schema::table('api_users', function (Blueprint $table) {
            $table->text('gmail_pass')->change();
        });

        foreach (DB::table('api_users')->select(['id', 'gmail_pass'])->orderBy('id')->cursor() as $apiUser) {
            $value = (string) $apiUser->gmail_pass;

            // Phase 2/3 stored this value in plaintext. Encrypt only values that
            // are not already valid Laravel encrypted payloads.
            try {
                Crypt::decryptString($value);
                $alreadyEncrypted = true;
            } catch (\Throwable) {
                $alreadyEncrypted = false;
            }

            if (!$alreadyEncrypted && $value !== '') {
                DB::table('api_users')->where('id', $apiUser->id)->update([
                    'gmail_pass' => Crypt::encryptString($value),
                ]);
            }
        }
    }

    public function down(): void
    {
        foreach (DB::table('api_users')->select(['id', 'gmail_pass'])->orderBy('id')->cursor() as $apiUser) {
            try {
                $plaintext = Crypt::decryptString((string) $apiUser->gmail_pass);
                DB::table('api_users')->where('id', $apiUser->id)->update(['gmail_pass' => $plaintext]);
            } catch (\Throwable) {
                // Leave an unknown payload untouched rather than destroying it.
            }
        }

        Schema::table('api_users', function (Blueprint $table) {
            $table->string('gmail_pass')->change();
        });
    }
};
