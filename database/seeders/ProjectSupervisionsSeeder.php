<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProjectSupervision;
use App\Models\Student;
use App\Models\Researcher;

class ProjectSupervisionsSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::pluck('id')->toArray();
        $researchers = Researcher::pluck('researcher_id')->toArray();

        for ($i = 0; $i < 20; $i++) {
            ProjectSupervision::create([
                'intern1_id' => fake()->randomElement($students),
                'intern2_id' => fake()->optional()->randomElement($students),
                'supervisor1_id' => fake()->randomElement($researchers),
                'supervisor2_id' => fake()->optional()->randomElement($researchers),

                'type' => fake()->randomElement(['pfe','spe','master']),
                'title' => fake()->sentence(),
                'theme' => fake()->word(),
                'summary' => fake()->optional()->paragraph(),
                'key_words' => fake()->optional()->words(5, true),
                'start_date' => fake()->date(),
                'planned_end_date' => fake()->optional()->date(),
                'real_end_date' => fake()->optional()->date(),
                'status' => fake()->randomElement(['completed','in_progress','cancelled','extended']),
            ]);
        }
    }
}