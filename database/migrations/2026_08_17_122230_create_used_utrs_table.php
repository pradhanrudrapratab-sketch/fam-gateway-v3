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
        Schema::create('used_utrs', function (Blueprint $table) {
            $table->id();
            $table->string('api_key');
            $table->string('utr');
            $table->decimal('amount', 10, 2)->nullable();
            $table->timestamps();

            $table->unique(['api_key', 'utr']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('used_utrs');
    }
};
