<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Researcher;

class LinkUsersToResearchersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all users
        $users = User::all();

        // Get the same number of researchers that have no user linked yet
        $researchers = Researcher::whereNull('user_id')->take($users->count())->get();

        // Link each user to a researcher and update their info
        foreach ($users as $index => $user) {

            // Stop if we run out of researchers
            if (!isset($researchers[$index])) break;

            $researcher = $researchers[$index];

            // Update researcher info from user
            $researcher->update([
                'user_id' => $user->id,
                'email'   => $user->email,
                'full_name' => $user->first_name.' '.$user->last_name,
                'phone'=>$user->phone,
            ]);

            $this->command->info(
                "Linked user [{$user->first_name}] " .
                "→ researcher [{$researcher->full_name}]"
            );
        }

        $this->command->info('Done! Linked ' . min($users->count(), $researchers->count()) . ' pairs.');
    }
}
