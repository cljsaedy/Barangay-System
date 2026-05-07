<?php

namespace Database\Factories;

use App\Models\{Official, Blotter};
use Illuminate\Database\Eloquent\Factories\Factory;

class BlotterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'complainant' => fake()->name(),
            'respondent' => fake()->name(),
            'incident_type' => fake()->randomElement(['Theft', 'Noise Complaint', 'Trespassing']),
            'location' => fake()->streetAddress(),
            'incident_date' => fake()->date(),
            'incident_time' => fake()->time('H:i'), // FIXED TIME FORMAT
            'details' => fake()->paragraph(),
            'status' => fake()->randomElement(['Open', 'Ongoing', 'Resolved']),
            'official_id' => Official::where('status', 'Active')->inRandomOrder()->first()?->id
        ];
    }
}
