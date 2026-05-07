<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\IssuedDocument;
use App\Models\Official;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class DocumentController extends Controller
{
    public function index()
    {
        $residents = Resident::orderBy('last_name')->get();
        $officials = Official::where('status', 'Active')->get();
        return view('documents.index', compact('residents', 'officials'));
    }

    public function getData()
    {
        $docs = IssuedDocument::query();
        $role = auth()->user()->role;

        return DataTables::of($docs)
            ->editColumn('created_at', function($row) {
                return $row->created_at->format('M d, Y h:i A');
            })
            ->addColumn('action', function($row) use ($role) {
                $btn = '<div class="flex space-x-2">';
                $btn .= '<a href="'.route('documents.print', $row->id).'" target="_blank" class="bg-green-100 text-green-600 p-2 rounded-lg hover:bg-green-600 hover:text-white transition"><i class="fa-solid fa-print"></i></a>';
                $btn .= '<button onclick="editDocument('.$row->id.')" class="bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-600 hover:text-white transition"><i class="fa-solid fa-pen-to-square"></i></button>';
                if ($role === 'Admin') {
                    $btn .= '<button onclick="deleteDocument('.$row->id.')" class="bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-600 hover:text-white transition"><i class="fa-solid fa-trash"></i></button>';
                }
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['action'])->make(true);
    }

    public function getTrashedDocuments()
    {
        $trashed = IssuedDocument::onlyTrashed();
        return DataTables::of($trashed)
            ->editColumn('deleted_at', fn($row) => $row->deleted_at->format('M d, Y H:i'))
            ->addColumn('action', function($row) {
                return '<div class="flex space-x-2">
                    <button onclick="restoreDocument('.$row->id.')" class="bg-green-100 text-green-600 px-3 py-1 rounded-lg font-bold text-xs hover:bg-green-600 hover:text-white transition">RESTORE</button>
                    <button onclick="forceDeleteDocument('.$row->id.')" class="bg-slate-800 text-white px-3 py-1 rounded-lg font-bold text-xs hover:bg-black transition text-[10px]">PERMANENT DELETE</button>
                </div>';
            })
            ->rawColumns(['action'])->make(true);
    }

    public function store(Request $request)
    {
        $type = $request->type;
        $residentId = $request->resident_id;
        $ownerName = ($type !== 'business') ? Resident::findOrFail($residentId)->full_name : $request->owner_name;

        $doc = IssuedDocument::updateOrCreate(
            ['id' => $request->document_id],
            [
                'resident_id'      => $residentId,
                'official_id'      => $request->official_id,
                'owner_name'       => $ownerName,
                'document_type'    => $type,
                'purpose'          => $request->purpose ?? 'N/A',
                'business_name'    => $request->business_name,
                'business_address' => $request->business_address,
            ]
        );

        return response()->json(['success' => 'Saved.', 'id' => $doc->id]);
    }

    public function edit($id) { return response()->json(IssuedDocument::find($id)); }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'Admin') return response()->json(['error' => 'Unauthorized'], 403);
        IssuedDocument::findOrFail($id)->delete();
        return response()->json(['success' => 'Moved to Archive.']);
    }

    public function restore($id)
    {
        IssuedDocument::withTrashed()->findOrFail($id)->restore();
        return response()->json(['success' => 'Document restored.']);
    }

    public function forceDelete($id)
    {
        IssuedDocument::withTrashed()->findOrFail($id)->forceDelete();
        return response()->json(['success' => 'Document permanently deleted.']);
    }

    public function print($id)
    {
        $doc = IssuedDocument::findOrFail($id);
        $captainName = $doc->official ? $doc->official->full_name : 'HON. ROBERT S. ROMANO';
        $captainPosition = $doc->official ? $doc->official->position : 'Punong Barangay';
        return view('documents.print', [
            'resident' => $doc->resident, 'type' => $doc->document_type, 'date' => Carbon::now()->format('jS \\of F, Y'),
            'ownerName' => $doc->owner_name, 'captainName' => $captainName, 'captainPosition' => $captainPosition,
            'purpose' => $doc->purpose, 'businessName' => $doc->business_name, 'businessAddress' => $doc->business_address
        ]);
    }
}
