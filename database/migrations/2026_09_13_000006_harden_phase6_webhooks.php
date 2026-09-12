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
        Schema::table('webhooks', function (Blueprint $table) {
            $table->text('secret')->change();
        });

        // Existing Phase 4/5 webhook secrets were plaintext. Encrypt them once.
        foreach (DB::table('webhooks')->select(['id', 'secret'])->orderBy('id')->cursor() as $webhook) {
            $value = (string) $webhook->secret;
            try {
                Crypt::decryptString($value);
                $alreadyEncrypted = true;
            } catch (\Throwable) {
                $alreadyEncrypted = false;
            }

            if (!$alreadyEncrypted && $value !== '') {
                DB::table('webhooks')->where('id', $webhook->id)->update([
                    'secret' => Crypt::encryptString($value),
                ]);
            }
        }

        Schema::table('webhook_logs', function (Blueprint $table) {
            $table->string('event_id', 80)->nullable()->after('webhook_id');
            $table->unsignedInteger('attempt')->default(1)->after('order_id');
            $table->timestamp('delivered_at')->nullable()->after('status');
            $table->index(['webhook_id', 'created_at']);
            $table->index(['event_id', 'attempt']);
        });

        // A delivery event is identified by the webhook + event id. The same
        // event id is reused across retries, while different endpoints receive
        // independent delivery records.
        Schema::table('webhook_logs', function (Blueprint $table) {
            $table->unique(['webhook_id', 'event_id'], 'webhook_logs_webhook_event_unique');
        });
    }

    public function down(): void
    {
        foreach (DB::table('webhooks')->select(['id', 'secret'])->orderBy('id')->cursor() as $webhook) {
            try {
                $plaintext = Crypt::decryptString((string) $webhook->secret);
                DB::table('webhooks')->where('id', $webhook->id)->update(['secret' => $plaintext]);
            } catch (\Throwable) {
                // Preserve unknown values rather than destroying them.
            }
        }

        Schema::table('webhook_logs', function (Blueprint $table) {
            $table->dropUnique('webhook_logs_webhook_event_unique');
            $table->dropIndex(['webhook_id', 'created_at']);
            $table->dropIndex(['event_id', 'attempt']);
            $table->dropColumn(['event_id', 'attempt', 'delivered_at']);
        });

        Schema::table('webhooks', function (Blueprint $table) {
            $table->string('secret')->change();
        });
    }
};
