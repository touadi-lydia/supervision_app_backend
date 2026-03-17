<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        $firstName = $this->faker->firstName();
        $lastName = $this->faker->lastName();
        
        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'username' => strtolower($firstName . '.' . $lastName),
            'phone' => $this->faker->unique()->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'role' => $this->faker->randomElement(['supervisor', 'labo_director', 'admin', 'researcher']),
            'is_active' => $this->faker->boolean(80),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'reinitialized_password' => false,
            'password_changed_at' => null,
            'remember_token' => Str::random(10),
        ];
    }
}