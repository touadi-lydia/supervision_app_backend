<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'institution' => $this->faker->randomElement(['ESI', 'USTHB', 'ENP', 'UMBB']),
            'level' => $this->faker->randomElement(['Bachelor 1', 'Bachelor 2', 'Bachelor 3', 'Master 1', 'Master 2', 'PhD']),
            'speciality' => $this->faker->randomElement(['AI', 'Networks', 'Security', 'Software Engineering', 'Data Science']),
            'academic_year' => '2025/2026',
            'status' => $this->faker->randomElement(['active', 'inactive', 'graduated', 'suspended']),
        ];
    }
}