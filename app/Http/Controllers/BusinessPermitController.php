<?php

namespace App\Http\Controllers;

use App\Models\BusinessPermit;
use App\Models\Official;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class BusinessPermitController extends Controller
{
    /**
     * Display the permit management interface with statistics.
     */
    public function index()
    {
        $officials = Official::where('status', 'Active')->get();

        $stats = $this->calculateStats();

        return view('permits.index', compact('officials', 'stats'));
    }

    private function calculateStats()
    {
        return [
            'total'   => BusinessPermit::count(),
            'active'  => BusinessPermit::where('expiry_date', '>', Carbon::now())->count(),
            'expired' => BusinessPermit::where('expiry_date', '<=', Carbon::now())->count(),
        ];
    }

    public function getStats() { return response()->json($this->calculateStats()); }

    /**
     * Fetch data for the server-side Yajra DataTable.
     */
    public function getPermits(Request $request)
    {
        $permits = BusinessPermit::query();
        $role = auth()->user()->role;

        return DataTables::of($permits)
            ->addColumn('action', function($row) use ($role) {
                $btn = '<div class="flex space-x-2">';
                $btn .= '<a href="'.route('permits.print', $row->id).'" target="_blank" class="bg-green-100 text-green-600 p-2 rounded-lg hover:bg-green-600 hover:text-white transition" title="Print"><i class="fa-solid fa-print"></i></a>';
                $btn .= '<button onclick="renewPermit('.$row->id.')" class="bg-amber-100 text-amber-600 p-2 rounded-lg hover:bg-amber-600 hover:text-white transition" title="Renew"><i class="fa-solid fa-arrows-rotate"></i></button>';
                $btn .= '<button onclick="editPermit('.$row->id.')" class="bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-600 hover:text-white transition" title="Edit"><i class="fa-solid fa-pen-to-square"></i></button>';

                if ($role === 'Admin') {
                    $btn .= '<button onclick="deletePermit('.$row->id.')" class="bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-600 hover:text-white transition" title="Delete"><i class="fa-solid fa-trash"></i></button>';
                }
                $btn .= '</div>';
                return $btn;
            })
            ->editColumn('status', fn($row) => Carbon::parse($row->expiry_date)->isPast() ? 'Expired' : 'Active')
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Fetch trashed data for Admin.
     */
    public function getTrashedPermits()
    {
        return DataTables::of(BusinessPermit::onlyTrashed())
            ->editColumn('deleted_at', fn($row) => $row->deleted_at->format('M d, Y H:i'))
            ->addColumn('action', fn($row) => '
                <div class="flex space-x-2">
                    <button onclick="restorePermit('.$row->id.')" class="bg-green-100 text-green-600 px-3 py-1 rounded-lg font-bold text-xs hover:bg-green-600 hover:text-white transition text-[10px]">RESTORE</button>
                    <button onclick="forceDeletePermit('.$row->id.')" class="bg-slate-800 text-white px-3 py-1 rounded-lg font-bold text-xs hover:bg-black transition text-[10px]">PERMANENT DELETE</button>
                </div>')->rawColumns(['action'])->make(true);
    }

    public function store(Request $request)
    {
        $id = $request->permit_id;
        $num = $request->permit_number;
        if (!$id) {
            $year = date('Y');
            $latest = BusinessPermit::where('permit_number', 'LIKE', "BNE-{$year}-%")->orderBy('permit_number', 'desc')->first();
            $next = $latest ? (int)substr($latest->permit_number, -4) + 1 : 1;
            $num = 'BNE-' . $year . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
        }
        $exp = Carbon::parse($request->issue_date)->addYear();
        $p = BusinessPermit::updateOrCreate(['id' => $id], array_merge($request->all(), ['permit_number' => $num, 'expiry_date' => $exp, 'status' => $exp->isPast() ? 'Expired' : 'Active']));
        return response()->json(['success' => 'Saved.', 'id' => $p->id]);
    }

    public function renew($id) {
        BusinessPermit::findOrFail($id)->update(['issue_date' => Carbon::now(), 'expiry_date' => Carbon::now()->addYear(), 'status' => 'Active']);
        return response()->json(['success' => 'Renewed.']);
    }

    public function edit($id) { return response()->json(BusinessPermit::find($id)); }

    public function print($id) {
        $p = BusinessPermit::findOrFail($id);
        return view('permits.print', [
            'permit' => $p,
            'qr_url' => route('permits.print', $p->id),
            'captainName' => $p->official?->full_name ?? 'HON. ROBERT S. ROMANO',
            'captainPosition' => $p->official?->position ?? 'Punong Barangay'
        ]);
    }

    public function destroy($id) { BusinessPermit::findOrFail($id)->delete(); return response()->json(['success' => 'Archived.']); }
    public function restore($id) { BusinessPermit::withTrashed()->findOrFail($id)->restore(); return response()->json(['success' => 'Restored.']); }
    public function forceDelete($id) { BusinessPermit::withTrashed()->findOrFail($id)->forceDelete(); return response()->json(['success' => 'Removed.']); }
}
