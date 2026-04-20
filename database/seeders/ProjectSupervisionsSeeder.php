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

            // interns
            $intern1 = fake()->randomElement($students);
            $remainingStudents = array_diff($students, [$intern1]);
            $intern2 = fake()->optional()->randomElement($remainingStudents);

            // supervisors
            $supervisor1 = fake()->randomElement($researchers);
            $remainingResearchers = array_diff($researchers, [$supervisor1]);
            $supervisor2 = fake()->optional()->randomElement($remainingResearchers);

            ProjectSupervision::create([
                'intern1_id' => $intern1,
                'intern2_id' => $intern2,
                'supervisor1_id' => $supervisor1,
                'supervisor2_id' => $supervisor2,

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