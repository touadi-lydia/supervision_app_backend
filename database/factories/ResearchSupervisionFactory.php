<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Researcher;

class ResearchSupervisionFactory extends Factory
{
    public function definition(): array
{
    $researchers = Researcher::pluck('researcher_id')->toArray();
 //here
   
    $supervisor1 = fake()->randomElement($researchers);
    $supervisor2 = fake()->optional()->randomElement(
        array_diff($researchers, [$supervisor1])
    );

    return [
        'researcher1_id' => fake()->randomElement($researchers),

        'supervisor1_id' => $supervisor1,
        'supervisor2_id' => $supervisor2,

        'title' => fake()->sentence(),
        'theme' => fake()->word(),
        'summary' => fake()->optional()->paragraph(),
        'key_words' => fake()->optional()->words(5, true),
        'start_date' => fake()->date(),
        'planned_end_date' => fake()->optional()->date(),
        'real_end_date' => fake()->optional()->date(),
        'status' => fake()->randomElement(['completed','in_progress','cancelled','extended']),
    ];
}
}