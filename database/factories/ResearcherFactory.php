<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Researcher;

class ResearcherFactory extends Factory
{
    protected $model = Researcher::class;

    public function definition(): array
    {
        $year = $this->faker->numberBetween(2018, 2023);
        $number = $this->faker->unique()->numberBetween(1, 999);
        $researcherId = 'ESI-' . $year . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
        
        $quality = $this->faker->randomElement(['Teacher-Researcher', 'Researcher', 'PhD Student']);
        
        return [
            'researcher_id' => $researcherId,
            'full_name' => $this->faker->name(),
            'email' => $this->faker->unique()->email(),
            'phone' => $this->faker->phoneNumber(),
            'diploma' => $this->faker->randomElement(['PhD', 'Master', 'Bachelor', 'HDR']),
            'original_institution' => $this->faker->randomElement(['ESI', 'USTHB', 'ENP', 'University Paris-Saclay', 'University of Toronto']),
            'quality' => $quality,
            'research_grade' => $quality === 'PhD Student' ? null : $this->faker->randomElement(['Research Associate', 'Research Fellow', 'Research Director']),
            'researcher_status' => $this->faker->randomElement(['Active', 'Inactive']),
            'hindex' => $this->faker->numberBetween(0, 50),
            'team' => $this->faker->randomElement(['AI', 'Networks', 'Security', 'Software Engineering', 'Data Science']),
            'dblp_url' => $this->faker->url(),
            'google_scholar_url' => $this->faker->url(),
            'researchgate_url' => $this->faker->url(),
            'personal_website_url' => $this->faker->optional(0.7)->url(),
        ];
    }
}