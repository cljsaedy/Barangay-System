<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function getUsers()
    {
        $users = User::query();
        return DataTables::of($users)
            ->addColumn('action', function($row) {
                if ($row->id == auth()->id()) return '';
                return '<button onclick="deleteUser('.$row->id.')" class="text-red-600 hover:bg-red-50 p-2 rounded-lg transition"><i class="fa-solid fa-trash"></i></button>';
            })
            ->make(true);
    }

    public function getLogs()
    {
        $logs = ActivityLog::with('user')->orderBy('created_at', 'desc');
        return DataTables::of($logs)
            ->addColumn('user_name', function($row) { return $row->user->name; })
            ->make(true);
    }

    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        return response()->json(['success' => 'User created.']);
    }

    public function backup()
    {
        $databaseName = config('database.connections.mysql.database');
        $userName = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');

        $filename = "backup-" . date('Y-m-d-H-i-s') . ".sql";

        // Command for Laragon/Windows environment
        $command = "mysqldump --user={$userName} --password={$password} {$databaseName} > " . storage_path("app/public/{$filename}");

        system($command);

        return response()->download(storage_path("app/public/{$filename}"))->deleteFileAfterSend(true);
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return response()->json(['success' => 'Deleted.']);
    }
}
