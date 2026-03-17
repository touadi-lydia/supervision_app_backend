<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\PreviousResearch;

class PreviousResearchFactory extends Factory
{
    protected $model = PreviousResearch::class;

    public function definition(): array
    {
        return [
            'start_date' => $this->faker->dateTimeBetween('-5 years', '-2 years')->format('Y-m-d'),
            'end_date' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'title' => $this->faker->sentence(8),
            'theme' => $this->faker->randomElement(['AI', 'Security', 'Networks', 'Data Science', 'Blockchain']),
            'resume' => $this->faker->paragraphs(3, true),
        ];
    }
}