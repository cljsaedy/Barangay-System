<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class OfficialFactory extends Factory
{
    public function definition(): array
    {
        $termStart = Carbon::now()->subYear(); // Started 1 year ago
        $termEnd = Carbon::now()->addYears(2); // Ends 2 years from now

        return [
            'first_name' => fake()->firstName(),
            'middle_initial' => strtoupper(fake()->randomLetter()),
            'last_name' => fake()->lastName(),
            'position' => fake()->randomElement(['Barangay Kagawad', 'SK Chairperson', 'Barangay Secretary', 'Barangay Treasurer']),
            'term_start' => $termStart->toDateString(),
            'term_end' => $termEnd->toDateString(),
            'status' => 'Active', // They are within the date range, so Active is correct
        ];
    }
}
