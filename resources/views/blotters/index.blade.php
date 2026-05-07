@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Blotter Management</h1>
        <p class="text-slate-500 mt-1">Incident logging and case tracking for Barangay New Era.</p>
    </div>
    @if(auth()->user()->role !== 'Committee')
    <button onclick="addBlotter()" class="bg-blue-800 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-blue-700 transition-all flex items-center">
        <i class="fa-solid fa-folder-plus mr-2 text-lg"></i>
        <span>File New Blotter</span>
    </button>
    @endif
</div>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 text-center">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-blue-600">
        <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Total Cases</p>
        <p class="text-3xl font-black text-slate-800">{{ number_format($stats['total']) }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-amber-500">
        <p class="text-amber-600 text-xs font-bold uppercase tracking-widest">Active / Open</p>
        <p class="text-3xl font-black text-slate-800">{{ number_format($stats['open']) }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-green-500">
        <p class="text-green-600 text-xs font-bold uppercase tracking-widest">Resolved</p>
        <p class="text-3xl font-black text-slate-800">{{ number_format($stats['resolved']) }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 overflow-hidden">
    <table id="blotter-table" class="w-full text-left">
        <thead>
            <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-widest font-black">
                <th class="px-4 py-4 border-b">ID</th>
                <th class="px-4 py-4 border-b">Complainant</th>
                <th class="px-4 py-4 border-b">Respondent</th>
                <th class="px-4 py-4 border-b">Date</th>
                <th class="px-4 py-4 border-b text-center">Status</th>
                <th class="px-4 py-4 border-b">Action</th>
            </tr>
        </thead>
        <tbody class="text-sm"></tbody>
    </table>
</div>

@if(auth()->user()->role == 'Admin')
<div class="mt-16 mb-6">
    <h2 class="text-xl font-black text-slate-400 uppercase tracking-widest flex items-center"><i class="fa-solid fa-box-archive mr-2"></i> Trashed Blotter Records</h2>
</div>
<div class="bg-slate-100 rounded-2xl border border-slate-200 shadow-inner p-6 overflow-hidden opacity-80">
    <table id="trashed-blotter-table" class="w-full text-left">
        <thead>
            <tr class="text-slate-400 text-[10px] uppercase tracking-widest font-black">
                <th class="pb-4">Complainant</th>
                <th class="pb-4">Type</th>
                <th class="pb-4">Deleted At</th>
                <th class="pb-4 text-right">Options</th>
            </tr>
        </thead>
        <tbody class="text-xs"></tbody>
    </table>
</div>
@endif

<!-- Modals (View, Add/Edit) - Removed Code for brevity, keep what you have -->

<div id="view-modal" class="fixed inset-0 bg-slate-900/50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl overflow-hidden flex flex-col max-h-[85vh] mt-12">
        <div class="bg-slate-800 px-6 py-4 flex justify-between items-center text-white shrink-0"><h3 class="font-bold uppercase tracking-widest text-xs" id="view-title">Case Narrative</h3><button onclick="$('#view-modal').addClass('hidden')"><i class="fa-solid fa-xmark text-xl"></i></button></div>
        <div class="p-8 overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div><h4 class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-2">Narrative</h4><p id="view-details" class="text-slate-700 leading-relaxed text-justify bg-slate-50 p-4 rounded-2xl border border-slate-100 min-h-[100px]"></p></div>
                <div class="grid grid-cols-2 gap-4"><div class="bg-slate-50 p-3 rounded-xl border border-slate-100"><span class="block text-[9px] font-bold text-slate-400 uppercase">Date</span><span id="view-date-time" class="font-bold text-slate-700 text-sm"></span></div><div class="bg-slate-50 p-3 rounded-xl border border-slate-100"><span class="block text-[9px] font-bold text-slate-400 uppercase">Location</span><span id="view-location" class="font-bold text-slate-700 text-sm"></span></div></div>
                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100"><span class="block text-[9px] font-bold text-slate-400 uppercase">Official</span><span id="view-official" class="font-bold text-slate-700 text-sm"></span></div>
            </div>
            <div id="view-attachment-container" class="flex flex-col items-center justify-center bg-slate-900 rounded-3xl min-h-[300px] text-white p-4 text-center"></div>
        </div>
    </div>
</div>

<div id="blotter-modal" class="fixed inset-0 bg-slate-900/50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden mt-12">
        <div class="bg-blue-800 px-6 py-4 flex justify-between items-center text-white shrink-0"><h3 class="font-bold" id="modal-title">Entry</h3><button onclick="closeModal()"><i class="fa-solid fa-xmark text-xl"></i></button></div>
        <form id="blotter-form" class="p-6 space-y-4" enctype="multipart/form-data">
            @csrf<input type="hidden" name="blotter_id" id="blotter_id">
            <div class="grid grid-cols-2 gap-4"><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Complainant</label><input type="text" name="complainant" id="complainant" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required></div><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Respondent</label><input type="text" name="respondent" id="respondent" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required></div></div>
            <div class="grid grid-cols-3 gap-4"><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Type</label><input type="text" name="incident_type" id="incident_type" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required></div><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Date</label><input type="date" name="incident_date" id="incident_date" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required></div><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Time</label><input type="time" name="incident_time" id="incident_time" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required></div></div>
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Location</label><input type="text" name="location" id="location" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required></div>
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Details</label><textarea name="details" id="details" rows="3" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required></textarea></div>
            <div class="grid grid-cols-2 gap-4"><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Status</label><select name="status" id="status" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none"><option value="Open">Open</option><option value="Ongoing">Ongoing</option><option value="Resolved">Resolved</option></select></div><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Official</label><select name="official_id" id="official_id" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none" required>@foreach($officials as $off)<option value="{{ $off->id }}">{{ $off->full_name }}</option>@endforeach</select></div></div>
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Evidence</label><input type="file" name="evidence_file" class="text-sm"></div>
            <div class="flex justify-end pt-4"><button type="submit" class="bg-blue-800 text-white px-8 py-2 rounded-lg font-bold">SAVE ENTRY</button></div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    var table, trashedTable;
    $(document).ready(function() {
        table = $('#blotter-table').DataTable({
            processing: true, serverSide: true, ajax: "{{ route('blotters.data') }}",
            columns: [ { data: 'id' }, { data: 'complainant', class: 'font-bold' }, { data: 'respondent' }, { data: 'incident_date' }, { data: 'status', render: d => `<span class="px-3 py-1 rounded-full text-[10px] font-black uppercase ${d=='Open'?'text-red-600 bg-red-50':'text-green-600 bg-green-50'}">${d}</span>`, class: 'text-center' }, { data: 'action', orderable: false, searchable: false } ]
        });

        if($('#trashed-blotter-table').length) {
            trashedTable = $('#trashed-blotter-table').DataTable({
                processing: true, serverSide: true, ajax: "{{ route('blotters.trashed') }}",
                columns: [ { data: 'complainant', class: 'font-bold' }, { data: 'incident_type' }, { data: 'deleted_at' }, { data: 'action', class: 'text-right' } ]
            });
        }

        $('#blotter-form').on('submit', function(e) {
            e.preventDefault();
            let fd = new FormData(this);
            $.ajax({ url: "{{ route('blotters.store') }}", method: "POST", data: fd, contentType: false, processData: false, success: () => { closeModal(); table.ajax.reload(null, false); location.reload(); } });
        });
    });

    function viewBlotterDetails(id) {
        $.get("/blotters/show/" + id, d => {
            $('#view-title').text('Case #' + d.id); $('#view-details').text(d.details); $('#view-date-time').text(moment(d.incident_date).format('MMMM DD, YYYY') + ' @ ' + d.incident_time);
            $('#view-location').text(d.location); $('#view-official').text(d.official ? d.official.first_name + ' ' + d.official.last_name : 'N/A');
            let mHtml = d.evidence_file ? `<img src="/storage/${d.evidence_file}" class="max-w-full rounded-2xl">` : '<p class="text-slate-500 italic">No evidence.</p>';
            $('#view-attachment-container').html(mHtml); $('#view-modal').removeClass('hidden');
        });
    }

    function restoreBlotter(id) {
        $.post("/blotters/restore/" + id, { _token: "{{ csrf_token() }}" }, () => { table.ajax.reload(); trashedTable.ajax.reload(); });
    }

    function forceDeleteBlotter(id) {
        if(confirm("Permanently delete record?")) $.ajax({ url: "/blotters/force-delete/" + id, type: 'DELETE', data: { _token: "{{ csrf_token() }}" }, success: () => trashedTable.ajax.reload() });
    }

    function deleteBlotter(id) {
        if(confirm("Archive?")) $.ajax({ url: "/blotters/delete/" + id, type: 'DELETE', data: { _token: "{{ csrf_token() }}" }, success: () => { table.ajax.reload(null, false); trashedTable.ajax.reload(); } });
    }

    function addBlotter() { $('#blotter-form')[0].reset(); $('#blotter_id').val(''); $('#blotter-modal').removeClass('hidden'); }
    function editBlotter(id) { $.get("/blotters/edit/"+id, d => { $('#blotter_id').val(d.id); $('#complainant').val(d.complainant); $('#respondent').val(d.respondent); $('#incident_type').val(d.incident_type); $('#incident_date').val(d.incident_date); $('#incident_time').val(d.incident_time); $('#location').val(d.location); $('#details').val(d.details); $('#status').val(d.status); $('#official_id').val(d.official_id); $('#blotter-modal').removeClass('hidden'); }); }
    function closeModal() { $('#blotter-modal').addClass('hidden'); }
</script>
@endpush
@endsection
