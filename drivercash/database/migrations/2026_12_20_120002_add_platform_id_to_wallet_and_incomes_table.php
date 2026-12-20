<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maxim_wallet_transactions', function (Blueprint $table) {
            $table->foreignId('platform_id')->nullable()->after('user_id')->constrained('driver_platforms')->nullOnDelete();
        });

        Schema::table('income_entries', function (Blueprint $table) {
            $table->foreignId('platform_id')->nullable()->after('user_id')->constrained('driver_platforms')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('maxim_wallet_transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('platform_id');
        });

        Schema::table('income_entries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('platform_id');
        });
    }
};

