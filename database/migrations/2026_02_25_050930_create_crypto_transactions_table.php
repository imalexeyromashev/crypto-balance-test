<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crypto_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('txid')->nullable()->unique();
            $table->enum('type', ['deposit', 'withdraw']);
            $table->decimal('amount', 20, 8);
            $table->decimal('old_balance', 20, 8);
            $table->decimal('new_balance', 20, 8);
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crypto_transactions');
    }
};
