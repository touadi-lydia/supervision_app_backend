<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ResearchResearcher;
use App\Models\Researcher;
use App\Models\PreviousResearch;

class ResearchResearcherFactory extends Factory
{
    protected $model = ResearchResearcher::class;

    public function definition(): array
    {
        $researchers = Researcher::pluck('researcher_id')->toArray();
        $researches = PreviousResearch::pluck('id')->toArray();

        return [
            'researcher_id' => fake()->randomElement($researchers),
            'research_id' => fake()->randomElement($researches),
            'role' => fake()->randomElement(['member','teamleader']),
        ];
    }
}