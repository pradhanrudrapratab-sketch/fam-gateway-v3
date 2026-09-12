<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('public_token', 80)->nullable()->unique()->after('order_id');
        });

        // Existing records get non-predictable public tokens.
        DB::table('orders')->whereNull('public_token')->orderBy('id')->eachById(function ($order) {
            DB::table('orders')->where('id', $order->id)->update([
                'public_token' => 'pay_' . bin2hex(random_bytes(32)),
            ]);
        });

        // Amounts have always been stored as paise in this project. Make that
        // contract explicit as an integer for financial correctness.
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('amount')->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['user_id', 'status', 'amount']);
            $table->index(['user_id', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['orders_user_id_status_amount_index']);
            $table->dropIndex(['orders_user_id_expires_at_index']);
            $table->dropUnique('orders_public_token_unique');
            $table->dropColumn('public_token');
        });
    }
};
