<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        // Drop old columns if they exist
        if (Schema::hasColumn('users', 'user_name')) {
            $table->dropUnique('users_user_name_unique');
            $table->dropColumn('user_name');
        }

        // Add new columns
        $table->string('first_name')->after('id');
        $table->string('last_name')->after('first_name');
        $table->string('phone')->unique()->nullable()->after('last_name');
        $table->string('username')->unique()->after('phone');

        // SQLite-compatible
        if (!Schema::hasColumn('users', 'role')) {
            $table->string('role')->default('researcher')->after('username');
        }

        $table->boolean('is_active')->default(true)->after('role');
        $table->timestamp('email_verified_at')->nullable()->after('is_active');
        $table->boolean('reinitialized_password')->default(false)->after('password');
        $table->dateTime('password_changed_at')->nullable()->after('reinitialized_password');
        $table->rememberToken()->after('password_changed_at');
    });
}

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name', 'last_name', 'phone', 'username',
                'is_active', 'email_verified_at', 'reinitialized_password',
                'password_changed_at', 'remember_token'
            ]);
            $table->string('user_name')->unique();
        });
    }
};