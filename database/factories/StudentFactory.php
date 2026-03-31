<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {   
        $year = $this->faker->numberBetween(2018, 2023);
        $number = $this->faker->unique()->numberBetween(1, 999);
        $studentId = 'ESI-' . $year . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
        return [
            'student_id' => $studentId,
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'institution' => $this->faker->randomElement(['ESI', 'USTHB', 'ENP', 'UMBB']),
            'level' => $this->faker->randomElement(['Bachelor 1', 'Bachelor 2', 'Bachelor 3', 'Master 1', 'Master 2', 'PhD']),
            'speciality' => $this->faker->randomElement(['AI', 'Networks', 'Security', 'Software Engineering', 'Data Science']),
            'academic_year' => '2025/2026',
            'status' => $this->faker->randomElement(['active', 'inactive', 'graduated', 'suspended']),
            // 'email' => $this->faker->unique()->email(),
        ];
    }
}