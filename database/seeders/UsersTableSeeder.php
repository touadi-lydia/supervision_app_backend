<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // Create 10 random users
        User::factory()->count(10)->create();

        // Optional: create a specific admin user
        User::factory()->create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'is_active' => true,
            'password' => bcrypt('admin123')
        ]);
    }
}