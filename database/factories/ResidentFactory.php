<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ResidentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'middle_initial' => strtoupper(fake()->randomLetter()),
            'last_name' => fake()->lastName(),
            'birth_date' => fake()->date('Y-m-d', '2010-01-01'), // Ages 14+
            'gender' => fake()->randomElement(['Male', 'Female']),
            'civil_status' => fake()->randomElement(['Single', 'Married', 'Widowed', 'Separated']),
            'address' => 'Subdivision ' . fake()->numberBetween(1, 5) . ', Street ' . fake()->numberBetween(1, 20) . ', Block ' . fake()->numberBetween(1, 50),
            'status' => 'Active',
            'is_voter' => fake()->boolean(80), // 80% are voters
        ];
    }
}
