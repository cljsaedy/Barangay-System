<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display the statistical demographic overview.
     */
    public function index()
    {
        // 1. Basic Population Totals
        $totalPopulation = Resident::count();

        // 2. Gender Distribution
        $genderData = [
            'Male' => Resident::where('gender', 'Male')->count(),
            'Female' => Resident::where('gender', 'Female')->count(),
        ];

        // 3. Voter Status
        $voterData = [
            'Voters' => Resident::where('is_voter', true)->count(),
            'Non-Voters' => Resident::where('is_voter', false)->count(),
        ];

        // 4. Age Group Brackets (PDF Requirement)
        $residents = Resident::all();
        $ageBrackets = [
            'Children (0-12)' => 0,
            'Teens (13-19)'   => 0,
            'Adults (20-59)'  => 0,
            'Seniors (60+)'   => 0,
        ];

        foreach ($residents as $r) {
            $age = $r->age;
            if ($age <= 12) $ageBrackets['Children (0-12)']++;
            elseif ($age <= 19) $ageBrackets['Teens (13-19)']++;
            elseif ($age <= 59) $ageBrackets['Adults (20-59)']++;
            else $ageBrackets['Seniors (60+)']++;
        }

        // 5. Residency Status Breakdown
        $statusData = [
            'Active' => Resident::where('status', 'Active')->count(),
            'Deceased' => Resident::where('status', 'Deceased')->count(),
            'Transferred' => Resident::where('status', 'Transferred')->count(),
        ];

        return view('reports.index', compact('genderData', 'voterData', 'ageBrackets', 'statusData', 'totalPopulation'));
    }

    /**
     * Export the demographic data to CSV.
     */
    public function exportExcel()
    {
        $residents = Resident::all();
        $filename = "Barangay_New_Era_Demographic_Report_" . date('Y-m-d') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Full Name', 'Gender', 'Age', 'Status', 'Voter Status', 'Address'];

        $callback = function() use($residents, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($residents as $r) {
                fputcsv($file, [$r->id, $r->full_name, $r->gender, $r->age, $r->status, $r->is_voter ? 'Voter' : 'Non-Voter', $r->address]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
