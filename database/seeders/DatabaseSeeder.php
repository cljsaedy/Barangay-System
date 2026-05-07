<?php

namespace Database\Seeders;

use App\Models\Resident;
use App\Models\Official;
use App\Models\Household;
use App\Models\Blotter;
use App\Models\BusinessPermit;
use App\Models\Committee;
use App\Models\CommitteeRecord;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CommitteeSeeder::class,
        ]);

        Resident::factory(50)->create();

        Official::create([
            'first_name' => 'ROBERT',
            'middle_initial' => 'S',
            'last_name' => 'ROMANO',
            'position' => 'Punong Barangay',
            'term_start' => '2023-01-01',
            'term_end' => '2027-12-31',
            'status' => 'Active',
        ]);
        Official::factory(9)->create();

        $potentialHeads = Resident::inRandomOrder()->take(10)->get();
        foreach($potentialHeads as $head) {
            $hh = Household::create([
                'household_number' => 'HH-' . fake()->unique()->numberBetween(100, 999),
                'purok_name' => 'Purok ' . fake()->numberBetween(1, 7),
                'head_of_family_id' => $head->id,
                'purok_leader' => fake()->name(),
            ]);
            $head->update(['household_id' => $hh->id, 'relationship' => 'Head of Family']);
            $members = Resident::whereNull('household_id')->inRandomOrder()->take(rand(2, 4))->get();
            foreach($members as $m) {
                $m->update(['household_id' => $hh->id, 'relationship' => fake()->randomElement(['Son', 'Daughter', 'Spouse', 'Parent'])]);
            }
        }

        Blotter::factory(15)->create();

        // Sequential Seeding for Business Permits
        for ($i = 1; $i <= 15; $i++) {
            $ref = 'BNE-2026-' . str_pad($i, 4, '0', STR_PAD_LEFT);
            BusinessPermit::factory()->create(['permit_number' => $ref]);
        }

        $committees = Committee::all();
        foreach($committees as $c) {
            CommitteeRecord::create([
                'committee_id' => $c->id,
                'record_type' => 'Activity',
                'title' => 'Initial ' . $c->name . ' Meeting',
                'details' => 'Discussion regarding projects for the fiscal year.',
                'date_recorded' => now(),
            ]);
        }
    }
}
