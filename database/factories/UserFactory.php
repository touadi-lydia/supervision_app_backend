<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'phone' => fake()->unique()->phoneNumber(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'role' => fake()->randomElement(['supervisor','labo_director','admin','labo_assistant']),
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
            'two_factor_enabled' => false,
            'reinitialized_password' => false,
            'password_changed_at' => null,
            'remember_token' => Str::random(10),
        ];
    }
}