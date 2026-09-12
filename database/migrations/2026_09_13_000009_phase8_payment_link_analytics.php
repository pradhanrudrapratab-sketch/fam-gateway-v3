<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_link_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_link_id')->nullable()->constrained('payment_links')->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('event_type', 32);
            $table->string('visitor_hash', 64)->nullable();
            $table->string('user_agent_hash', 64)->nullable();
            $table->string('referer', 2048)->nullable();
            $table->timestamps();

            $table->index(['payment_link_id', 'event_type', 'created_at']);
            $table->index(['user_id', 'event_type', 'created_at']);
            $table->index(['order_id', 'event_type']);
        });

        // Phase 7 briefly marked links as "paid" after one successful payment,
        // which conflicts with the documented reusable-link behavior. Normalize
        // those legacy rows back to active; individual orders remain successful.
        if (Schema::hasTable('payment_links')) {
            DB::table('payment_links')->where('status', 'paid')->update(['status' => 'active']);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_link_events');
    }
};
