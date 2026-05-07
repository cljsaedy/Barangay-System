<?php

namespace App\Http\Controllers;

use App\Models\Official;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class OfficialController extends Controller
{
    public function index() { return view('officials.index'); }

    public function getOfficials(Request $request)
    {
        $officials = Official::query();
        $role = auth()->user()->role;

        return DataTables::of($officials)
            ->addColumn('full_name', fn($row) => $row->full_name)
            ->filterColumn('full_name', function($query, $keyword) {
                $query->whereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$keyword}%"]);
            })
            ->orderColumn('full_name', function ($query, $order) {
                $query->orderBy('last_name', $order)->orderBy('first_name', $order);
            })
            ->editColumn('status', fn($row) => Carbon::now()->gt(Carbon::parse($row->term_end)) ? 'Inactive' : 'Active')
            ->addColumn('action', function($row) use ($role) {
                if ($role !== 'Admin') return '<span class="text-slate-400 text-xs italic">View Only</span>';
                return '
                    <div class="flex space-x-2">
                        <button onclick="editOfficial('.$row->id.')" class="bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-600 hover:text-white transition"><i class="fa-solid fa-user-pen"></i></button>
                        <button onclick="deleteOfficial('.$row->id.')" class="bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-600 hover:text-white transition"><i class="fa-solid fa-trash"></i></button>
                    </div>';
            })->rawColumns(['action'])->make(true);
    }

    public function getTrashedOfficials()
    {
        return DataTables::of(Official::onlyTrashed())
            ->addColumn('full_name', fn($row) => $row->full_name)
            ->filterColumn('full_name', function($query, $keyword) {
                $query->whereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$keyword}%"]);
            })
            ->orderColumn('full_name', function ($query, $order) {
                $query->orderBy('last_name', $order);
            })
            ->editColumn('deleted_at', fn($row) => $row->deleted_at->format('M d, Y H:i'))
            ->addColumn('action', fn($row) => '
                <div class="flex space-x-2">
                    <button onclick="restoreOfficial('.$row->id.')" class="bg-green-100 text-green-600 px-3 py-1 rounded-lg font-bold text-xs hover:bg-green-600 hover:text-white transition text-[10px]">RESTORE</button>
                    <button onclick="forceDeleteOfficial('.$row->id.')" class="bg-slate-800 text-white px-3 py-1 rounded-lg font-bold text-xs hover:bg-black transition text-[10px]">PERMANENT DELETE</button>
                </div>')->rawColumns(['action'])->make(true);
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'Admin') return response()->json(['error' => 'Unauthorized'], 403);
        $status = Carbon::now()->gt(Carbon::parse($request->term_end)) ? 'Inactive' : 'Active';
        Official::updateOrCreate(['id' => $request->official_id], array_merge($request->all(), ['status' => $status]));
        return response()->json(['success' => 'Saved.']);
    }

    public function edit($id) { return response()->json(Official::find($id)); }
    public function destroy($id) { Official::findOrFail($id)->delete(); return response()->json(['success' => 'Archived.']); }
    public function restore($id) { Official::withTrashed()->findOrFail($id)->restore(); return response()->json(['success' => 'Restored.']); }
    public function forceDelete($id) { Official::withTrashed()->findOrFail($id)->forceDelete(); return response()->json(['success' => 'Removed.']); }
}
