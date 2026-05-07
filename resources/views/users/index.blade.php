@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">System Security</h1>
        <p class="text-slate-500 mt-1">Manage user access, audit activity logs, and database backups.</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('backup') }}" class="bg-slate-800 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-black transition-all flex items-center">
            <i class="fa-solid fa-database mr-2"></i> Export Database
        </a>
        <button onclick="addUser()" class="bg-blue-800 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-blue-700 transition-all flex items-center">
            <i class="fa-solid fa-user-shield mr-2"></i> New User
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- User Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 overflow-hidden">
        <h2 class="text-lg font-bold text-slate-800 mb-6 uppercase tracking-widest text-xs">System Users</h2>
        <table id="user-table" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase font-black">
                    <th class="px-4 py-4 border-b">Name</th>
                    <th class="px-4 py-4 border-b">Role</th>
                    <th class="px-4 py-4 border-b">Action</th>
                </tr>
            </thead>
            <tbody class="text-sm"></tbody>
        </table>
    </div>

    <!-- Activity Log -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 overflow-hidden">
        <h2 class="text-lg font-bold text-slate-800 mb-6 uppercase tracking-widest text-xs">Activity Audit Log</h2>
        <table id="log-table" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase font-black">
                    <th class="px-4 py-4 border-b">Time</th>
                    <th class="px-4 py-4 border-b">User</th>
                    <th class="px-4 py-4 border-b">Action</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-500"></tbody>
        </table>
    </div>
</div>

<!-- Add User Modal -->
<div id="user-modal" class="fixed inset-0 bg-slate-900/50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-blue-800 px-6 py-4 flex justify-between items-center text-white">
            <h3 class="font-bold">Register New Access</h3>
            <button onclick="$('#user-modal').addClass('hidden')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="user-form" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Full Name</label>
                <input type="text" name="name" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Email</label>
                <input type="email" name="email" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Temporary Password</label>
                <input type="password" name="password" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">System Role</label>
                <select name="role" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required>
                    <option value="Admin">Admin (Full Control)</option>
                    <option value="Secretary">Secretary (Management)</option>
                    <option value="Committee">Committee (Records Only)</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-blue-800 text-white font-bold py-3 rounded-lg hover:bg-blue-900 transition-all mt-4">Create User Account</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#user-table').DataTable({
            processing: true, serverSide: true,
            ajax: "{{ route('users.data') }}",
            columns: [
                { data: 'name', class: 'font-bold' },
                { data: 'role', render: function(data){ return `<span class="bg-blue-50 text-blue-700 px-2 py-1 rounded text-[10px] font-bold">${data}</span>`; } },
                { data: 'action', orderable: false }
            ]
        });

        $('#log-table').DataTable({
            processing: true, serverSide: true,
            ajax: "{{ route('logs.data') }}",
            columns: [
                { data: 'created_at', render: function(data){ return moment(data).format('MM/DD HH:mm'); } },
                { data: 'user_name' },
                { data: 'action', class: 'font-bold text-slate-700' }
            ],
            order: [[0, 'desc']]
        });

        $('#user-form').on('submit', function(e) {
            e.preventDefault();
            $.post("{{ route('users.store') }}", $(this).serialize(), function() { location.reload(); });
        });
    });

    function addUser() { $('#user-modal').removeClass('hidden'); }
    function deleteUser(id) { if(confirm("Revoke access?")) $.ajax({ url: "/users/delete/" + id, type: 'DELETE', data: { _token: "{{ csrf_token() }}" }, success: function() { location.reload(); } }); }
</script>
@endpush
@endsection
