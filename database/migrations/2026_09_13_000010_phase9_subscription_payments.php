<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('payment_id', 80)->unique();
            $table->string('public_token', 96)->unique();
            $table->unsignedBigInteger('amount');
            $table->string('status', 24)->default('pending')->index();
            $table->string('utr', 32)->nullable()->unique();
            $table->string('transaction_id', 80)->nullable()->index();
            $table->string('sender_name', 255)->nullable();
            $table->dateTime('payment_time')->nullable();
            $table->dateTime('expires_at')->nullable()->index();
            $table->dateTime('verified_at')->nullable()->index();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_payments');
    }
};
