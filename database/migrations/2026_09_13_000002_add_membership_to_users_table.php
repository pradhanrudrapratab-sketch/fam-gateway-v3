<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('trial_started_at')->nullable()->after('firebase_uid');
            $table->timestamp('trial_expires_at')->nullable()->after('trial_started_at');
            $table->string('premium_status', 20)->default('trial')->after('trial_expires_at');
            $table->timestamp('premium_started_at')->nullable()->after('premium_status');
            $table->timestamp('premium_expires_at')->nullable()->after('premium_started_at');
            $table->string('account_status', 20)->default('active')->after('premium_expires_at');
        });

        // Existing non-admin accounts receive a single 10-day trial from this migration's execution time.
        $now = now();
        DB::table('users')->where(function ($query) {
            $query->whereNull('is_admin')->orWhere('is_admin', false);
        })->whereNull('trial_started_at')->update([
            'trial_started_at' => $now,
            'trial_expires_at' => $now->copy()->addDays(10),
            'premium_status' => 'trial',
            'account_status' => 'active',
        ]);

        DB::table('users')->where('is_admin', true)->update([
            'premium_status' => 'active',
            'account_status' => 'active',
        ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'trial_started_at',
                'trial_expires_at',
                'premium_status',
                'premium_started_at',
                'premium_expires_at',
                'account_status',
            ]);
        });
    }
};
