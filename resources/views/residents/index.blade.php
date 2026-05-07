@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Resident Management</h1>
        <p class="text-slate-500 font-medium mt-1">Manage and track demographic data, residency status, and voter information for Barangay New Era.</p>
    </div>
    @if(auth()->user()->role !== 'Committee')
    <button onclick="addResident()" class="bg-blue-800 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-blue-700 transition-all flex items-center shrink-0">
        <i class="fa-solid fa-user-plus mr-2 text-lg"></i>
        <span>Register New Resident</span>
    </button>
    @endif
</div>

<!-- Stats -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-blue-600 text-center">
        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Residents</p>
        <p class="text-2xl font-black text-slate-800" id="stat-total">{{ number_format($stats['total']) }}</p>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-green-500 text-center">
        <p class="text-green-600 text-[10px] font-black uppercase tracking-widest mb-1">Active</p>
        <p class="text-2xl font-black text-slate-800" id="stat-active">{{ number_format($stats['active']) }}</p>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-red-500 text-center">
        <p class="text-red-600 text-[10px] font-black uppercase tracking-widest mb-1">Deceased</p>
        <p class="text-2xl font-black text-slate-800" id="stat-deceased">{{ number_format($stats['deceased']) }}</p>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-amber-500 text-center">
        <p class="text-amber-600 text-[10px] font-black uppercase tracking-widest mb-1">Transferred</p>
        <p class="text-2xl font-black text-slate-800" id="stat-transferred">{{ number_format($stats['transferred']) }}</p>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-indigo-600 text-center">
        <p class="text-indigo-600 text-[10px] font-black uppercase tracking-widest mb-1">Barangay Voters</p>
        <p class="text-2xl font-black text-slate-800" id="stat-voters">{{ number_format($stats['voters']) }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 overflow-hidden">
    <table id="residents-table" class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-widest font-black">
                <th class="px-4 py-4 border-b">ID</th>
                <th class="px-4 py-4 border-b">Full Name</th>
                <th class="px-4 py-4 border-b text-center">Age</th>
                <th class="px-4 py-4 border-b">Gender</th>
                <th class="px-4 py-4 border-b text-center">Voter</th>
                <th class="px-4 py-4 border-b text-center">Status</th>
                <th class="px-4 py-4 border-b">Action</th>
            </tr>
        </thead>
        <tbody class="text-sm text-slate-600"></tbody>
    </table>
</div>

@if(auth()->user()->role == 'Admin')
<div class="mt-16 mb-6">
    <h2 class="text-xl font-black text-slate-400 uppercase tracking-widest flex items-center"><i class="fa-solid fa-box-archive mr-2"></i> Trashed Records</h2>
</div>
<div class="bg-slate-100 rounded-2xl border border-slate-200 p-6 overflow-hidden">
    <table id="trashed-table" class="w-full text-left border-collapse">
        <thead>
            <tr class="text-slate-400 text-[10px] uppercase tracking-widest font-black">
                <th class="pb-4">Name</th>
                <th class="pb-4">Deleted At</th>
                <th class="pb-4 text-right">Options</th>
            </tr>
        </thead>
        <tbody class="text-xs text-slate-500"></tbody>
    </table>
</div>
@endif

<!-- View Details Modal -->
<div id="view-resident-modal" class="fixed inset-0 bg-slate-900/50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden mt-12">
        <div class="bg-slate-800 px-6 py-4 flex justify-between items-center text-white shrink-0">
            <h3 class="font-bold uppercase tracking-widest text-xs">Resident Information Profile</h3>
            <button onclick="$('#view-resident-modal').addClass('hidden')"><i class="fa-solid fa-xmark text-xl"></i></button>
        </div>
        <div class="p-8">
            <div class="flex items-center space-x-6 mb-8 pb-8 border-b border-slate-100">
                <div class="h-20 w-20 rounded-2xl bg-blue-600 flex items-center justify-center text-white text-3xl font-black">
                    <span id="view-initial"></span>
                </div>
                <div>
                    <h2 id="view-full-name" class="text-2xl font-black text-slate-800"></h2>
                    <p id="view-id-display" class="text-blue-600 font-bold text-xs uppercase tracking-widest"></p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-y-6 text-sm">
                <div><span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Age & Gender</span><p class="font-bold text-slate-700"><span id="view-age"></span> years old, <span id="view-gender"></span></p></div>
                <div><span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Birth Date</span><p id="view-birth-date" class="font-bold text-slate-700"></p></div>
                <div><span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Civil Status</span><p id="view-civil-status" class="font-bold text-slate-700"></p></div>
                <div><span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Voter Status</span><p id="view-voter-status" class="font-bold text-indigo-600"></p></div>
                <div class="col-span-2"><span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Address</span><p id="view-address" class="font-bold text-slate-700 leading-relaxed"></p></div>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal -->
<div id="resident-modal" class="fixed inset-0 bg-slate-900/50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden mt-12">
        <div class="bg-blue-800 px-6 py-4 flex justify-between items-center text-white shrink-0">
            <h3 class="font-bold" id="modal-title">Resident Profile</h3>
            <button onclick="closeModal()"><i class="fa-solid fa-xmark text-xl"></i></button>
        </div>
        <form id="resident-form" class="p-6 space-y-4">
            @csrf<input type="hidden" name="resident_id" id="resident_id">
            <div class="grid grid-cols-3 gap-4">
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">First Name</label><input type="text" name="first_name" id="first_name" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500" required></div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">M.I.</label><input type="text" name="middle_initial" id="middle_initial" maxlength="1" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none"></div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Last Name</label><input type="text" name="last_name" id="last_name" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Birth Date</label><input type="date" name="birth_date" id="birth_date" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required></div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Gender</label><select name="gender" id="gender" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none"><option value="Male">Male</option><option value="Female">Female</option></select></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Civil Status</label><select name="civil_status" id="civil_status" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none"><option value="Single">Single</option><option value="Married">Married</option><option value="Widowed">Widowed</option><option value="Separated">Separated</option></select></div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Status</label><select name="status" id="status" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none"><option value="Active">Active</option><option value="Deceased">Deceased</option><option value="Transferred">Transferred</option></select></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Address</label><input type="text" name="address" id="address" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500" required></div>
            <div class="flex items-center space-x-2 py-2 bg-slate-50 p-3 rounded-lg border border-slate-100">
                <input type="checkbox" name="is_voter" id="is_voter" value="1" class="w-5 h-5 text-blue-600 rounded">
                <label for="is_voter" class="text-sm font-bold text-slate-700 uppercase cursor-pointer">Registered Voter</label>
            </div>
            <div class="flex justify-end pt-4"><button type="submit" id="save-btn" class="bg-blue-800 text-white px-8 py-2 rounded-lg font-bold hover:bg-blue-900 shadow-md">Save Resident</button></div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    var table, trashedTable;
    $(document).ready(function() {
        table = $('#residents-table').DataTable({
            processing: true, serverSide: true, ajax: "{{ route('residents.data') }}",
            columns: [
                { data: 'id' }, { data: 'full_name', class: 'font-bold text-slate-800' }, { data: 'age', class: 'text-center' }, { data: 'gender' }, { data: 'is_voter', class: 'text-center' },
                { data: 'status', render: d => `<span class="px-3 py-1 rounded-full text-[10px] font-black uppercase ${d=='Active'?'text-green-600 bg-green-50':'text-red-600 bg-red-50'}">${d}</span>`, class: 'text-center' },
                { data: 'action', orderable: false, searchable: false },
            ]
        });

        if ($('#trashed-table').length) {
            trashedTable = $('#trashed-table').DataTable({
                processing: true, serverSide: true, ajax: "{{ route('residents.trashed') }}",
                columns: [ { data: 'full_name', class: 'font-bold' }, { data: 'deleted_at' }, { data: 'action', class: 'text-right' } ]
            });
        }

        $('#resident-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({ url: "{{ route('residents.store') }}", method: "POST", data: $(this).serialize(), success: () => { closeModal(); table.ajax.reload(null, false); refreshStats(); } });
        });
    });

    function viewResidentDetails(id) {
        $.get("/residents/show/" + id, function(data) {
            $('#view-initial').text(data.full_name.charAt(0));
            $('#view-full-name').text(data.full_name);
            $('#view-id-display').text('System ID: ' + data.id);
            $('#view-age').text(data.age);
            $('#view-gender').text(data.gender);
            $('#view-birth-date').text(data.birth_date);
            $('#view-civil-status').text(data.civil_status);
            $('#view-voter-status').text(data.is_voter);
            $('#view-address').text(data.address);
            $('#view-resident-modal').removeClass('hidden');
        });
    }

    function refreshStats() {
        $.get("{{ route('residents.stats') }}", function(data) {
            $('#stat-total').text(data.total); $('#stat-active').text(data.active); $('#stat-deceased').text(data.deceased); $('#stat-transferred').text(data.transferred); $('#stat-voters').text(data.voters);
        });
    }

    function restoreResident(id) { $.post("/residents/restore/"+id, {_token:"{{csrf_token()}}"}, () => { table.ajax.reload(); trashedTable.ajax.reload(); refreshStats(); }); }
    function forceDeleteResident(id) { if(confirm("Permanently delete?")) $.ajax({ url:"/residents/force-delete/"+id, type:'DELETE', data:{_token:"{{csrf_token()}}"}, success:()=>{ trashedTable.ajax.reload(); refreshStats(); } }); }
    function addResident() { $('#resident-form')[0].reset(); $('#resident_id').val(''); $('#modal-title').text('Register Resident'); $('#resident-modal').removeClass('hidden'); }
    function editResident(id) { $.get("/residents/edit/"+id, d => { $('#resident_id').val(d.id); $('#first_name').val(d.first_name); $('#middle_initial').val(d.middle_initial); $('#last_name').val(d.last_name); $('#birth_date').val(d.birth_date); $('#gender').val(d.gender); $('#civil_status').val(d.civil_status); $('#address').val(d.address); $('#status').val(d.status); $('#is_voter').prop('checked', d.is_voter==1); $('#resident-modal').removeClass('hidden'); }); }
    function deleteResident(id) { if(confirm("Archive?")) $.ajax({ url: "/residents/delete/"+id, type:'DELETE', data:{_token:"{{csrf_token()}}"}, success:()=> { table.ajax.reload(null,false); if(trashedTable) trashedTable.ajax.reload(); refreshStats(); } }); }
    function closeModal() { $('#resident-modal').addClass('hidden'); }
</script>
@endpush
@endsection
