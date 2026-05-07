<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ResidentController extends Controller
{
    public function index()
    {
        $stats = $this->calculateStats();
        return view('residents.index', compact('stats'));
    }

    private function calculateStats()
    {
        return [
            'total'       => Resident::count(),
            'active'      => Resident::where('status', 'Active')->count(),
            'deceased'    => Resident::where('status', 'Deceased')->count(),
            'transferred' => Resident::where('status', 'Transferred')->count(),
            'voters'      => Resident::where('is_voter', 1)->count(),
        ];
    }

    public function getStats() { return response()->json($this->calculateStats()); }

    public function getResidents(Request $request)
    {
        $residents = Resident::query();
        $role = auth()->user()->role;

        return DataTables::of($residents)
            ->addColumn('full_name', fn($row) => $row->full_name)
            ->addColumn('age', fn($row) => $row->age)
            ->filterColumn('full_name', function($query, $keyword) {
                $query->whereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$keyword}%"]);
            })
            ->editColumn('is_voter', fn($row) => $row->is_voter ? '<span class="text-blue-600 font-bold">Yes</span>' : '<span class="text-slate-400">No</span>')
            ->addColumn('action', function($row) use ($role) {
                $btn = '<div class="flex space-x-2">';
                $btn .= '<button onclick="viewResidentDetails('.$row->id.')" class="bg-slate-100 text-slate-600 p-2 rounded-lg hover:bg-slate-600 hover:text-white transition" title="View Details"><i class="fa-solid fa-eye"></i></button>';

                if ($role !== 'Committee') {
                    $btn .= '<button onclick="editResident('.$row->id.')" class="bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-600 hover:text-white transition" title="Edit Profile"><i class="fa-solid fa-pen-to-square"></i></button>';
                    if ($role == 'Admin') {
                        $btn .= '<button onclick="deleteResident('.$row->id.')" class="bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-600 hover:text-white transition" title="Delete"><i class="fa-solid fa-trash"></i></button>';
                    }
                }
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['action', 'is_voter'])->make(true);
    }

    public function getTrashedResidents()
    {
        return DataTables::of(Resident::onlyTrashed())
            ->addColumn('full_name', fn($row) => $row->full_name)
            ->editColumn('deleted_at', fn($row) => $row->deleted_at->format('M d, Y H:i'))
            ->addColumn('action', fn($row) => '
                <div class="flex space-x-2">
                    <button onclick="restoreResident('.$row->id.')" class="bg-green-100 text-green-600 px-3 py-1 rounded-lg font-bold text-xs hover:bg-green-600 hover:text-white transition">RESTORE</button>
                    <button onclick="forceDeleteResident('.$row->id.')" class="bg-slate-800 text-white px-3 py-1 rounded-lg font-bold text-xs hover:bg-black transition text-[10px]">PERMANENT DELETE</button>
                </div>')->rawColumns(['action'])->make(true);
    }

    public function store(Request $request)
    {
        Resident::updateOrCreate(['id' => $request->resident_id], $request->all());
        return response()->json(['success' => 'Saved.']);
    }

    public function show($id)
    {
        // IMPORTANT: We use withTrashed() in case you want to view archived records too
        $resident = Resident::withTrashed()->findOrFail($id);

        return response()->json([
            'id' => $resident->id,
            'full_name' => $resident->full_name,
            'age' => $resident->age,
            'gender' => $resident->gender,
            'birth_date' => \Carbon\Carbon::parse($resident->birth_date)->format('F d, Y'),
            'civil_status' => $resident->civil_status,
            'address' => $resident->address,
            'status' => $resident->status,
            'is_voter' => $resident->is_voter ? 'REGISTERED' : 'NOT REGISTERED',
        ]);
    }

    public function edit($id) { return response()->json(Resident::find($id)); }
    public function destroy($id) { Resident::findOrFail($id)->delete(); return response()->json(['success' => 'Archived.']); }
    public function restore($id) { Resident::withTrashed()->findOrFail($id)->restore(); return response()->json(['success' => 'Restored.']); }
    public function forceDelete($id) { Resident::withTrashed()->findOrFail($id)->forceDelete(); return response()->json(['success' => 'Deleted.']); }
}
