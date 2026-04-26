<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Researcher;
use Illuminate\Support\Facades\Hash;

class CreateUsersForResearchersSeeder extends Seeder
{
    public function run() {

        // Get all researchers that don't have a user linked
        $researchers = Researcher::whereNull('user_id')->get();

        $this->command->info("Found {$researchers->count()} researchers without a user account.");

        foreach ($researchers as $researcher) {
                // No user exists → create one using the factory
                $user = User::factory()->create([
                    'email'    => $researcher->email,
                    'password' => Hash::make($researcher->researcher_id),
                    'role'     => fake()->randomElement(['supervisor', 'labo_director', 'labo_assistant']),
                ]);

                // Link the new user to the researcher
                $researcher->update(['user_id' => $user->id]);
                
                $this->command->info(
                    "Created user [{$researcher->email}]  [{$researcher->researcher_id}] [{$researcher->user_id}] [{$user->role}]"
                );
        }

        $this->command->info('Done! Processed ' . $researchers->count() . ' researchers.');
    }
}
