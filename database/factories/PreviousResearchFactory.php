<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PreviousResearchFactory extends Factory
{
    public function definition(): array
    {
        return [
            'start_date' => fake()->date(),
            'end_date' => fake()->optional()->date(),
            'titre' => fake()->sentence(),
            'theme' => fake()->word(),
            'resume' => fake()->optional()->paragraph(),
        ];
    }
}