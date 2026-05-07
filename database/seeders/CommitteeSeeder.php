<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Committee;

class CommitteeSeeder extends Seeder
{
    public function run(): void
    {
        $committees = [
            ['name' => 'Peace and Order', 'icon' => 'fa-shield-halved', 'color' => 'blue', 'description' => 'Security, BPSO, and Incident reports.'],
            ['name' => 'Health', 'icon' => 'fa-heart-pulse', 'color' => 'red', 'description' => 'Medical missions, vaccinations, and clinic inventory.'],
            ['name' => 'Education', 'icon' => 'fa-graduation-cap', 'color' => 'indigo', 'description' => 'Scholarships, literacy programs, and school events.'],
            ['name' => 'Infrastructure', 'icon' => 'fa-trowel-bricks', 'color' => 'orange', 'description' => 'Construction, maintenance, and project proposals.'],
            ['name' => 'Environment', 'icon' => 'fa-leaf', 'color' => 'green', 'description' => 'Clean-up drives, waste management, and street sweepers.'],
            ['name' => 'Livelihood', 'icon' => 'fa-briefcase', 'color' => 'teal', 'description' => 'Skills training, success stories, and job creation.'],
            ['name' => 'Transport & Comm.', 'icon' => 'fa-bus', 'color' => 'purple', 'description' => 'Road safety, TODA profiling, and signage.'],
            ['name' => 'DRRRM', 'icon' => 'fa-cloud-showers-heavy', 'color' => 'rose', 'description' => 'Disaster drills, rescue equipment, and emergency logs.'],
        ];

        foreach ($committees as $c) {
            Committee::create($c);
        }
    }
}
