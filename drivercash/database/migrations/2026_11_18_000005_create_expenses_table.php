<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('expense_category_id')->constrained()->cascadeOnDelete();
            $table->date('date')->index();
            $table->unsignedBigInteger('amount'); // Rupiah integer
            $table->string('payment_method', 30)->default('cash'); // cash, saldo_maxim, bank
            $table->text('notes')->nullable();
            $table->foreignId('wallet_transaction_id')->nullable()->constrained('maxim_wallet_transactions')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};

