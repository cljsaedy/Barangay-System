<?php

namespace App\Http\Controllers;

use App\Models\Household;
use App\Models\Resident;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class HouseholdController extends Controller
{
    public function index()
    {
        $stats = [
            'total_households' => Household::count(),
            'total_voters' => Resident::where('is_voter', 1)->count(),
        ];

        $availableResidents = Resident::whereNull('household_id')
            ->orderBy('last_name')
            ->get();

        return view('households.index', compact('stats', 'availableResidents'));
    }

    public function getHouseholds(Request $request)
    {
        $households = Household::with(['headOfFamily', 'members']);
        $role = auth()->user()->role;

        return DataTables::of($households)
            ->addColumn('total_members', function ($row) {
                return $row->members->count();
            })
            ->addColumn('total_voters', function ($row) {
                return $row->members->where('is_voter', 1)->count();
            })
            ->addColumn('head_name', function ($row) {
                return $row->headOfFamily ? $row->headOfFamily->full_name : 'N/A';
            })
            ->addColumn('action', function ($row) use ($role) {
                $btn = '<div class="flex space-x-2">';
                $btn .= '<button onclick="manageMembers(' . $row->id . ')" class="bg-indigo-100 text-indigo-600 p-2 rounded-lg hover:bg-indigo-600 hover:text-white transition" title="Manage Members"><i class="fa-solid fa-users-gear"></i></button>';

                if ($role !== 'Committee') {
                    $btn .= '<button onclick="editHousehold(' . $row->id . ')" class="bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-600 hover:text-white transition" title="Edit"><i class="fa-solid fa-pen-to-square"></i></button>';

                    if ($role == 'Admin') {
                        $btn .= '<button onclick="deleteHousehold(' . $row->id . ')" class="bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-600 hover:text-white transition" title="Delete"><i class="fa-solid fa-trash"></i></button>';
                    }
                }

                $btn .= '</div>';

                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $hh_number = str_starts_with($request->household_number, 'HH-')
            ? $request->household_number
            : 'HH-' . $request->household_number;

        $purok_name = str_starts_with($request->purok_name, 'Purok ')
            ? $request->purok_name
            : 'Purok ' . $request->purok_name;

        if ($request->household_id) {
            $oldHh = Household::find($request->household_id);

            if ($oldHh) {
                Resident::where('id', $oldHh->head_of_family_id)->update([
                    'household_id' => null,
                    'relationship' => null,
                ]);
            }
        }

        $hh = Household::updateOrCreate(
            ['id' => $request->household_id],
            [
                'household_number' => $hh_number,
                'purok_name' => $purok_name,
                'head_of_family_id' => $request->head_of_family_id,
                'purok_leader' => $request->purok_leader,
            ]
        );

        Resident::where('id', $request->head_of_family_id)->update([
            'household_id' => $hh->id,
            'relationship' => 'Head of Family',
        ]);

        return response()->json([
            'success' => 'Household saved.',
        ]);
    }

    public function getMembers($id)
    {
        return response()->json([
            'members' => Resident::where('household_id', $id)
                ->orderBy('last_name')
                ->get(),

            'available' => Resident::whereNull('household_id')
                ->orderBy('last_name')
                ->get(),
        ]);
    }

    public function addMember(Request $request)
    {
        Resident::where('id', $request->resident_id)->update([
            'household_id' => $request->household_id,
            'relationship' => $request->relationship,
        ]);

        return response()->json([
            'success' => 'Member added.',
        ]);
    }

    public function removeMember($id)
    {
        $res = Resident::findOrFail($id);

        if ($res->relationship == 'Head of Family') {
            return response()->json([
                'error' => 'Cannot remove the primary Head of Family.',
            ], 403);
        }

        Resident::where('id', $id)->update([
            'household_id' => null,
            'relationship' => null,
        ]);

        return response()->json([
            'success' => 'Member removed from household.',
        ]);
    }

    public function edit($id)
    {
        $hh = Household::findOrFail($id);

        return response()->json([
            'household' => $hh,

            'available' => Resident::whereNull('household_id')
                ->orWhere('id', $hh->head_of_family_id)
                ->orderBy('last_name')
                ->get(),
        ]);
    }

    public function destroy($id)
    {
        Resident::where('household_id', $id)->update([
            'household_id' => null,
            'relationship' => null,
        ]);

        Household::findOrFail($id)->delete();

        return response()->json([
            'success' => 'Deleted.',
        ]);
    }
}
