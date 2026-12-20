<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('income_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date')->index();
            $table->unsignedBigInteger('total_income')->default(0); // Rupiah as integer
            $table->unsignedInteger('total_orders')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            // Satu pengguna hanya boleh memiliki satu rekap pendapatan per tanggal
            $table->unique(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('income_entries');
    }
};

