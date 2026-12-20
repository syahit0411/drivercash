<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('money_allocations', function (Blueprint $table) {
            // allocation_type: percentage atau fixed (nominal)
            $table->string('allocation_type', 20)->default('percentage')->after('name');
            // color untuk tampilan UI
            $table->string('color', 20)->default('#10B981')->after('notes');
            // is_active untuk menonaktifkan tanpa menghapus
            $table->boolean('is_active')->default(true)->after('color');
        });
    }

    public function down(): void
    {
        Schema::table('money_allocations', function (Blueprint $table) {
            $table->dropColumn(['allocation_type', 'color', 'is_active']);
        });
    }
};
