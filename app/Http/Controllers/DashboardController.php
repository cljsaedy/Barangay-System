<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\IssuedDocument;
use App\Models\Blotter;
use App\Models\BusinessPermit;
use App\Models\Official;
use App\Models\Household;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the Command Center overview.
     */
    public function index()
    {
        // 1. Core Statistics
        $stats = [
            'residents'   => Resident::count(),
            'households'  => Household::count(),
            'docs'        => IssuedDocument::count(),
            'blotters'    => Blotter::where('status', '!=', 'Resolved')->where('status', '!=', 'Dismissed')->count(),
            'permits'     => BusinessPermit::where('status', 'Active')->count(),
        ];

        // 2. Highlighted Officials (Ranked: Captain -> Kagawad -> Others)
        $officialOrdering = [
            'Punong Barangay' => 1,
            'Barangay Kagawad' => 2,
            'SK Chairperson' => 3,
            'Barangay Secretary' => 4,
            'Barangay Treasurer' => 5,
        ];

        $officials = Official::where('status', 'Active')->get()->sortBy(function($official) use ($officialOrdering) {
            return $officialOrdering[$official->position] ?? 99;
        });

        // 3. Recent Operational Data
        $recentDocs = IssuedDocument::latest()->take(4)->get();
        $recentBlotters = Blotter::latest()->take(4)->get();

        return view('dashboard', compact('stats', 'officials', 'recentDocs', 'recentBlotters'));
    }
}
