<?php

namespace App\Http\Controllers;

use App\Models\Committee;
use App\Models\CommitteeRecord;
use App\Models\Official;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class CommitteeController extends Controller
{
    public function index() { return view('committees.index', ['committees' => Committee::with('chairperson')->get()]); }

    public function show($id) {
        $committee = Committee::with('chairperson')->findOrFail($id);
        $officials = Official::where('status', 'Active')->get();
        $committeeTypes = [
            'Peace and Order' => ['Activity (Patrols/Drills)', 'Accomplishment', 'Incident/Blotter Record', 'Resolution/Policy', 'Attendance Sheet', 'Partnership Record', 'Training/Seminar', 'BPSO List', 'Photo/Video Content'],
            'Health' => ['Health Activity/Seminar', 'Accomplishment', 'Health Report', 'Inventory (Supplies/Meds)', 'Attendance Sheet', 'Partnership Record', 'Certificate/Accreditation', 'Clinic Staff List', 'Photo/Video Content'],
            'Education' => ['School Event/Scholarship', 'Accomplishment (Scholars)', 'Education Report', 'Attendance Sheet', 'Certificate/Award', 'Partnership Record', 'Photo/Video Content'],
            'Infrastructure' => ['Construction/Maintenance', 'Accomplishment', 'Project Report/Proposal', 'Inventory (Materials)', 'Financial Record', 'Attendance Sheet', 'Permit/Contract', 'Photo/Video Content'],
            'Environment' => ['Clean-up/Waste Management', 'Accomplishment', 'Environmental Report', 'Attendance Sheet', 'Inventory (Cleaning Tools)', 'Partnership Record', 'Certificate/Recognition', 'Street Sweeper List', 'Photo/Video Content'],
            'Livelihood' => ['Skills Training/Product Marketing', 'Accomplishment', 'Livelihood Report', 'Attendance Sheet', 'Inventory (Equipment)', 'Partnership Record', 'Certificate/Recognition', 'Photo/Video Content'],
            'Transport & Comm.' => ['Safety Seminar/Traffic Management', 'Accomplishment', 'Transport Report', 'Attendance Sheet', 'Inventory (Radios/Tools)', 'Partnership Record', 'Resolution/Policy', 'TODA/Driver Profile', 'Photo/Video Content'],
            'DRRRM' => ['Disaster Drill/Evacuation Planning', 'Accomplishment', 'Hazard Map/Risk Assessment', 'Attendance Sheet', 'Inventory (Rescue/Relief)', 'Partnership Record', 'Certificate/Recognition', 'Emergency Log', 'Evacuation Center Record', 'Photo/Video Content'],
        ];
        $types = $committeeTypes[$committee->name] ?? ['General Activity', 'Report', 'Photo/Video Content'];
        return view('committees.show', compact('committee', 'officials', 'types'));
    }

    public function getRecords(Request $request, $committee_id)
    {
        $data = CommitteeRecord::where('committee_id', $committee_id)->orderBy('date_recorded', 'desc');
        $role = auth()->user()->role;

        return DataTables::of($data)
            ->addColumn('action', function($row) use ($role) {
                // View button for everyone
                $btn = '<div class="flex space-x-2"><button onclick="viewRecordDetails('.$row->id.')" class="bg-blue-50 text-blue-600 p-2 rounded-lg transition" title="View"><i class="fa-solid fa-eye"></i></button>';

                // Secretary is View Only
                if ($role == 'Secretary') { return $btn . '</div>'; }

                // Admin and Committee get Edit/Delete
                $btn .= '<button onclick="editRecord('.$row->id.')" class="bg-amber-100 text-amber-600 p-2 rounded-lg transition" title="Edit"><i class="fa-solid fa-pen-to-square"></i></button>';
                $btn .= '<button onclick="deleteRecord('.$row->id.')" class="bg-red-100 text-red-600 p-2 rounded-lg transition" title="Delete"><i class="fa-solid fa-trash"></i></button></div>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function showRecord($id) { return response()->json(CommitteeRecord::find($id)); }

    public function storeRecord(Request $request) {
        if (auth()->user()->role == 'Secretary') return response()->json(['error' => 'Unauthorized'], 403);
        $data = $request->except('attachment', 'record_id');
        if ($request->hasFile('attachment')) {
            if ($request->record_id) {
                $old = CommitteeRecord::find($request->record_id);
                if ($old && $old->attachment_path) Storage::disk('public')->delete($old->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('committee_files', 'public');
        }
        CommitteeRecord::updateOrCreate(['id' => $request->record_id], $data);
        return response()->json(['success' => 'Saved.']);
    }

    public function updateChair(Request $request, $id) {
        if (auth()->user()->role !== 'Admin') return back()->with('error', 'Unauthorized');
        Committee::where('id', $id)->update(['chairperson_id' => $request->chairperson_id]);
        return back()->with('success', 'Updated.');
    }

    public function destroyRecord($id) {
        if (auth()->user()->role == 'Secretary') return response()->json(['error' => 'Unauthorized'], 403);
        $record = CommitteeRecord::findOrFail($id);
        if ($record->attachment_path) Storage::disk('public')->delete($record->attachment_path);
        $record->delete();
        return response()->json(['success' => 'Deleted.']);
    }
}
