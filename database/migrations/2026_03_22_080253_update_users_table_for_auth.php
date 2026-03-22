<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // First, drop the old users table if it exists
        if (Schema::hasTable('users')) {
            // Backup any existing data? If not, just drop
            Schema::dropIfExists('users');
        }
        
        // Create the new users table with correct structure
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone')->unique();
            $table->string('username')->unique();
            $table->string('email')->unique();
            
            // Updated role enum with labo_assistant
            $table->enum('role', [
                'supervisor', 
                'labo_director', 
                'labo_assistant', 
                'admin'
            ])->default('labo_assistant');
            
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            // Two-factor authentication fields
            $table->string('two_factor_code')->nullable();
            $table->dateTime('two_factor_expires_at')->nullable();
            $table->boolean('two_factor_enabled')->default(false);
            
            // Password management
            $table->boolean('reinitialized_password')->default(false);
            $table->dateTime('password_changed_at')->nullable();
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};