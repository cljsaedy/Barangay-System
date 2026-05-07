<?php

namespace App\Http\Controllers;

use App\Models\Blotter;
use App\Models\Official;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BlotterController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Blotter::count(),
            'open' => Blotter::where('status', 'Open')->count(),
            'resolved' => Blotter::where('status', 'Resolved')->count(),
        ];
        $officials = Official::where('status', 'Active')->get();
        return view('blotters.index', compact('stats', 'officials'));
    }

    public function getBlotters(Request $request)
    {
        $blotters = Blotter::query();
        $role = auth()->user()->role;

        return DataTables::of($blotters)
            ->addColumn('action', function($row) use ($role) {
                $btn = '<div class="flex space-x-2">';
                $btn .= '<button onclick="viewBlotterDetails('.$row->id.')" class="bg-slate-100 text-slate-600 p-2 rounded-lg hover:bg-slate-600 hover:text-white transition"><i class="fa-solid fa-eye"></i></button>';
                $btn .= '<a href="'.route('blotters.print', $row->id).'" target="_blank" class="bg-green-100 text-green-600 p-2 rounded-lg hover:bg-green-600 hover:text-white transition"><i class="fa-solid fa-print"></i></a>';

                if ($role !== 'Committee') {
                    $btn .= '<button onclick="editBlotter('.$row->id.')" class="bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-600 hover:text-white transition"><i class="fa-solid fa-pen-to-square"></i></button>';
                    if ($role == 'Admin') {
                        $btn .= '<button onclick="deleteBlotter('.$row->id.')" class="bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-600 hover:text-white transition"><i class="fa-solid fa-trash"></i></button>';
                    }
                }
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['action'])->make(true);
    }

    public function getTrashedBlotters()
    {
        $trashed = Blotter::onlyTrashed();
        return DataTables::of($trashed)
            ->editColumn('deleted_at', fn($row) => $row->deleted_at->format('M d, Y H:i'))
            ->addColumn('action', function($row) {
                return '<div class="flex space-x-2">
                    <button onclick="restoreBlotter('.$row->id.')" class="bg-green-100 text-green-600 px-3 py-1 rounded-lg font-bold text-xs hover:bg-green-600 hover:text-white transition">RESTORE</button>
                    <button onclick="forceDeleteBlotter('.$row->id.')" class="bg-slate-800 text-white px-3 py-1 rounded-lg font-bold text-xs hover:bg-black transition text-[10px]">PERMANENT DELETE</button>
                </div>';
            })
            ->rawColumns(['action'])->make(true);
    }

    public function store(Request $request)
    {
        $data = $request->except('evidence_file', 'blotter_id');
        if ($request->hasFile('evidence_file')) {
            $data['evidence_file'] = $request->file('evidence_file')->store('blotter_evidence', 'public');
        }
        Blotter::updateOrCreate(['id' => $request->blotter_id], $data);
        return response()->json(['success' => 'Saved.']);
    }

    public function show($id) { return response()->json(Blotter::with('official')->findOrFail($id)); }
    public function edit($id) { return response()->json(Blotter::find($id)); }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'Admin') return response()->json(['error' => 'Unauthorized'], 403);
        Blotter::findOrFail($id)->delete();
        return response()->json(['success' => 'Archived.']);
    }

    public function restore($id)
    {
        Blotter::withTrashed()->findOrFail($id)->restore();
        return response()->json(['success' => 'Restored.']);
    }

    public function forceDelete($id)
    {
        $blotter = Blotter::withTrashed()->findOrFail($id);
        if ($blotter->evidence_file) Storage::disk('public')->delete($blotter->evidence_file);
        $blotter->forceDelete();
        return response()->json(['success' => 'Permanently deleted.']);
    }

    public function print($id)
    {
        $blotter = Blotter::findOrFail($id);
        $captainName = $blotter->official ? $blotter->official->full_name : 'HON. ROBERT S. ROMANO';
        $captainPosition = $blotter->official ? $blotter->official->position : 'Punong Barangay';
        return view('blotters.print', compact('blotter', 'captainName', 'captainPosition'));
    }
}
