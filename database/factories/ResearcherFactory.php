<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Researcher;

class ResearcherFactory extends Factory
{
    protected $model = Researcher::class;

    public function definition(): array
    {
        return [
            'researcher_id' => (string) fake()->unique()->numberBetween(10000, 99999),
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'degree' => fake()->sentence(),
            'original_institution' => fake()->company(),
            'role' => fake()->randomElement(['teacher_researcher','researcher','phd_student']),
            'research_grade' => fake()->optional()->randomElement(['research_associate','research_officer','research_director']),
            'status' => 'active',
            'hindex' => fake()->numberBetween(0,50),
            'team' => fake()->word(),
            'url_dblp' => fake()->url(),
            'url_google_scholar' => fake()->url(),
            'url_researchgate' => fake()->url(),
            'url_personal' => fake()->url(),
        ];
    }
}