<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('used_utrs', function (Blueprint $table) {
            $table->unsignedBigInteger('merchant_id')->nullable()->after('id');
            $table->string('transaction_id')->nullable()->after('utr');
            $table->string('order_id')->nullable()->after('transaction_id');
            $table->timestamp('used_at')->nullable()->after('order_id');
        });

        DB::table('used_utrs')->orderBy('id')->eachById(function ($row) {
            $merchantId = DB::table('api_users')->where('api_key', $row->api_key)->value('user_id');
            DB::table('used_utrs')->where('id', $row->id)->update([
                'merchant_id' => $merchantId,
                'used_at' => $row->created_at,
            ]);
        });

        // The legacy api_key+utr constraint remains for backward compatibility,
        // while merchant_id+utr becomes the authoritative merchant-scoped guard.
        Schema::table('used_utrs', function (Blueprint $table) {
            $table->unique(['merchant_id', 'utr'], 'used_utrs_merchant_utr_unique');
            $table->index(['merchant_id', 'used_at']);
            $table->index(['merchant_id', 'order_id']);
        });
    }

    public function down(): void
    {
        Schema::table('used_utrs', function (Blueprint $table) {
            $table->dropUnique('used_utrs_merchant_utr_unique');
            $table->dropIndex('used_utrs_merchant_id_used_at_index');
            $table->dropIndex('used_utrs_merchant_id_order_id_index');
            $table->dropColumn(['merchant_id', 'transaction_id', 'order_id', 'used_at']);
        });
    }
};
