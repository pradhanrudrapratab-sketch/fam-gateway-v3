<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('api_users', function (Blueprint $table) {
            $table->string('api_key_last4', 8)->nullable()->after('api_key');
            $table->index('api_key_last4');
        });

        DB::table('api_users')->orderBy('id')->eachById(function ($row) {
            $key = (string) $row->api_key;
            if ($key !== '' && !preg_match('/^[a-f0-9]{64}$/', $key)) {
                DB::table('api_users')->where('id', $row->id)->update([
                    'api_key_last4' => substr($key, -4),
                    'api_key' => hash('sha256', $key),
                ]);
            } elseif ($key !== '') {
                DB::table('api_users')->where('id', $row->id)->update([
                    'api_key_last4' => $row->api_key_last4 ?: substr($key, -4),
                ]);
            }
        });
    }

    public function down(): void
    {
        // Hashes cannot be reversed into the original bearer keys. The migration
        // is intentionally not destructive on rollback; remove only the metadata.
        Schema::table('api_users', function (Blueprint $table) {
            $table->dropIndex(['api_key_last4']);
            $table->dropColumn('api_key_last4');
        });
    }
};
