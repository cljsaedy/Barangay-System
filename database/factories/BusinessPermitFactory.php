<?php

namespace Database\Factories;

use App\Models\Official;
use Illuminate\Database\Eloquent\Factories\Factory;

class BusinessPermitFactory extends Factory
{
    public function definition(): array
    {
        $issue = fake()->dateTimeBetween('-6 months', 'now');
        return [
            'permit_number' => 'TEMP', // Will be overwritten by Seeder
            'business_name' => fake()->company() . ' ' . fake()->randomElement(['Store', 'Shop', 'Cafe', 'Ventures']),
            'owner_name'    => fake()->name(),
            'business_type' => fake()->randomElement(['Retail', 'Food Service', 'Services', 'Manufacturing']),
            'issue_date'    => $issue->format('Y-m-d'),
            'expiry_date'   => date('Y-m-d', strtotime($issue->format('Y-m-d') . ' +1 year')),
            'status'        => 'Active',
            'official_id'   => Official::where('status', 'Active')->inRandomOrder()->first()?->id,
        ];
    }
}
