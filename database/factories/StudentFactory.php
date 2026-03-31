<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Student; 

class StudentFactory extends Factory
{
    protected $model = Student::class; 

    public function definition(): array
    {
        $esiId = str_pad(fake()->numberBetween(0, 99), 2, '0', STR_PAD_LEFT)
               . '/'
               . str_pad(fake()->numberBetween(0, 99999), 5, '0', STR_PAD_LEFT);

        return [
            'id' => (string) $esiId,
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'institution' => fake()->company(),
            'level' => fake()->randomElement(['1CP','2CP','1CS','2CS','3CS']),
            'speciality' => fake()->word(),
            'academic_year' => '2026',
            'status' => fake()->randomElement(['active','inactive']),
        ];
    }
}