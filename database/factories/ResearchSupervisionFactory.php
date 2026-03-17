<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ResearchSupervision;
use App\Models\Researcher;

class ResearchSupervisionFactory extends Factory
{
    protected $model = ResearchSupervision::class;

    public function definition(): array
    {
        // Get random researcher IDs
        $researcherIds = \App\Models\Researcher::pluck('researcher_id')->toArray();
        $researcher1 = !empty($researcherIds) ? $this->faker->randomElement($researcherIds) : null;
        $supervisor1 = !empty($researcherIds) ? $this->faker->randomElement($researcherIds) : null;
        $supervisor2 = !empty($researcherIds) && $this->faker->boolean(30) ? $this->faker->randomElement($researcherIds) : null;
        
        // Handle real_end_date safely
        $realEndDate = null;
        if ($this->faker->boolean(30)) {
            $realEndDate = $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d');
        }
        
        return [
            'researcher1_id' => $researcher1,
            'supervisor1_id' => $supervisor1,
            'supervisor2_id' => $supervisor2,
            'type' => $this->faker->randomElement(['research', 'study', 'analysis']),
            'title' => $this->faker->sentence(8),
            'theme' => $this->faker->randomElement(['AI', 'Security', 'Networks', 'Data Science']),
            'summary' => $this->faker->paragraphs(2, true),
            'key_words' => $this->faker->words(5, true),
            'start_date' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'date' => $this->faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'prevented_date' => null,
            'real_end_date' => $realEndDate,
            'status' => $this->faker->randomElement(['planned', 'in_progress', 'completed', 'cancelled', 'postponed']),
        ];
    }
}