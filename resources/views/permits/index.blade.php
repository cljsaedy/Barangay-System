@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
    <div><h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Business Permit Management</h1><p class="text-slate-500 font-medium mt-1">Official registry for local establishments in Barangay New Era.</p></div>
    @if(auth()->user()->role !== 'Committee')
    <button onclick="addPermit()" class="bg-blue-800 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-blue-700 transition-all flex items-center shrink-0"><i class="fa-solid fa-file-circle-plus mr-2 text-lg"></i><span>Register New Business</span></button>
    @endif
</div>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 text-center">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-blue-600"><p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Registered</p><p class="text-3xl font-black text-slate-800" id="stat-total">{{ number_format($stats['total']) }}</p></div>
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-green-500"><p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Active Permits</p><p class="text-3xl font-black text-green-600" id="stat-active">{{ number_format($stats['active']) }}</p></div>
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-red-500"><p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Expired / Overdue</p><p class="text-3xl font-black text-red-600" id="stat-expired">{{ number_format($stats['expired']) }}</p></div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 overflow-hidden"><table id="permit-table" class="w-full text-left"><thead><tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-widest font-black"><th class="px-4 py-4 border-b">Ref No.</th><th class="px-4 py-4 border-b">Business Name</th><th class="px-4 py-4 border-b">Owner</th><th class="px-4 py-4 border-b text-center">Expiry</th><th class="px-4 py-4 border-b text-center">Status</th><th class="px-4 py-4 border-b">Action</th></tr></thead><tbody class="text-sm"></tbody></table></div>

@if(auth()->user()->role == 'Admin')
<div class="mt-16 mb-6"><h2 class="text-xl font-black text-slate-400 uppercase tracking-widest flex items-center"><i class="fa-solid fa-box-archive mr-2"></i> Archived Permits</h2></div>
<div class="bg-slate-100 rounded-2xl border border-slate-200 shadow-inner p-6 overflow-hidden opacity-80"><table id="trashed-table" class="w-full text-left"><thead><tr class="text-slate-400 text-[10px] uppercase tracking-widest font-black"><th>Ref No</th><th>Business</th><th>Deleted At</th><th class="text-right">Options</th></tr></thead><tbody class="text-xs"></tbody></table></div>
@endif

<!-- Modal Section (Add/Edit) -->
<div id="permit-modal" class="fixed inset-0 bg-slate-900/50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden mt-12">
        <div class="bg-blue-800 px-6 py-4 flex justify-between items-center text-white shrink-0"><h3 class="font-bold" id="modal-title">Registration</h3><button onclick="closeModal()"><i class="fa-solid fa-xmark text-xl"></i></button></div>
        <form id="permit-form" class="p-6 space-y-4">@csrf<input type="hidden" name="permit_id" id="permit_id"><input type="hidden" name="permit_number" id="permit_number">
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Business Name</label><input type="text" name="business_name" id="business_name" class="w-full border rounded-lg px-3 py-2 outline-none focus:border-blue-500" required></div>
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Owner Name</label><input type="text" name="owner_name" id="owner_name" class="w-full border rounded-lg px-3 py-2 outline-none focus:border-blue-500" required></div>
            <div class="grid grid-cols-2 gap-4"><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Type</label><input type="text" name="business_type" id="business_type" class="w-full border rounded-lg px-3 py-2 outline-none"></div><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Issue Date</label><input type="date" name="issue_date" id="issue_date" class="w-full border rounded-lg px-3 py-2 outline-none" required></div></div>
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Official</label><select name="official_id" id="permit_official_id" class="w-full border rounded-lg px-3 py-2 outline-none focus:border-blue-500" required>@foreach($officials as $off)<option value="{{ $off->id }}">{{ $off->full_name }}</option>@endforeach</select></div>
            <div class="flex justify-end pt-4"><button type="submit" id="save-btn" class="bg-blue-800 text-white px-8 py-2 rounded-lg font-bold">SAVE & PRINT</button></div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    var table, trashedTable;
    $(document).ready(function() {
        table = $('#permit-table').DataTable({
            processing: true, serverSide: true, ajax: "{{ route('permits.data') }}",
            columns: [ { data: 'permit_number', class: 'font-bold text-blue-800' }, { data: 'business_name' }, { data: 'owner_name' }, { data: 'expiry_date', render: d => moment(d).format('MMM DD, YYYY') }, { data: 'status', render: d => `<span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase ${d=='Active'?'text-green-600 bg-green-50':'text-red-600 bg-red-50'}">${d}</span>`, class: 'text-center' }, { data: 'action', orderable: false, searchable: false } ]
        });

        if($('#trashed-table').length) {
            trashedTable = $('#trashed-table').DataTable({
                processing: true, serverSide: true, ajax: "{{ route('permits.trashed') }}",
                columns: [ { data: 'permit_number', class: 'font-bold' }, { data: 'business_name' }, { data: 'deleted_at' }, { data: 'action', class: 'text-right' } ]
            });
        }

        $('#permit-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({ url: "{{ route('permits.store') }}", method: "POST", data: $(this).serialize(), success: function(r) { closeModal(); table.ajax.reload(null, false); refreshStats(); window.open("/permits/print/" + r.id, '_blank'); } });
        });
    });

    function refreshStats() { $.get("{{ route('permits.stats') }}", d => { $('#stat-total').text(d.total); $('#stat-active').text(d.active); $('#stat-expired').text(d.expired); }); }
    function restorePermit(id) { $.post("/permits/restore/"+id, {_token:"{{csrf_token()}}"}, () => { table.ajax.reload(); trashedTable.ajax.reload(); refreshStats(); }); }
    function forceDeletePermit(id) { if(confirm("Permanently remove?")) $.ajax({ url: "/permits/force-delete/"+id, type:'DELETE', data:{_token:"{{csrf_token()}}"}, success:()=> { trashedTable.ajax.reload(); refreshStats(); } }); }
    function addPermit() { $('#permit-form')[0].reset(); $('#permit_id').val(''); $('#modal-title').text('New Business'); $('#permit-modal').removeClass('hidden'); }
    function editPermit(id) { $.get("/permits/edit/"+id, d => { $('#permit_id').val(d.id); $('#permit_number').val(d.permit_number); $('#business_name').val(d.business_name); $('#owner_name').val(d.owner_name); $('#business_type').val(d.business_type); $('#issue_date').val(d.issue_date); $('#permit_official_id').val(d.official_id); $('#permit-modal').removeClass('hidden'); }); }
    function renewPermit(id) { if(confirm("Renew?")) $.ajax({ url: "/permits/renew/"+id, type:'POST', data:{_token:"{{csrf_token()}}"}, success:()=>{ table.ajax.reload(); refreshStats(); } }); }
    function deletePermit(id) { if(confirm("Archive?")) $.ajax({ url: "/permits/delete/"+id, type:'DELETE', data:{_token:"{{csrf_token()}}"}, success:()=>{ table.ajax.reload(null,false); trashedTable.ajax.reload(); refreshStats(); } }); }
    function closeModal() { $('#permit-modal').addClass('hidden'); }
</script>
@endpush
@endsection
