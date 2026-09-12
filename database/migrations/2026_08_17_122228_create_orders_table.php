<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('order_id')->unique();
            $table->string('upi_id');
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('pending');
            $table->string('utr')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('sender_name')->nullable();
            $table->string('payment_time')->nullable();
            $table->string('slug')->nullable();
            $table->string('redirect_url')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
