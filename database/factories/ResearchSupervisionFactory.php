<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Researcher;

class ResearchSupervisionFactory extends Factory
{
    public function definition(): array
    {
       
$researchers = Researcher::pluck('researcher_id')->toArray();
        return [
            
            'researcher1_id' => fake()->randomElement($researchers),
            'supervisor1_id' => fake()->randomElement($researchers),
            'supervisor2_id' => fake()->optional()->randomElement($researchers),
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