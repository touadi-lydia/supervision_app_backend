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
            Schema::table('researchers', function (Blueprint $table) {
        if (Schema::hasColumn('researchers', 'user_id')) {$table->dropColumn('user_id');}});

    Schema::table('researchers', function (Blueprint $table) {
        $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('researchers', function (Blueprint $table) {
            
        });
    }
};
