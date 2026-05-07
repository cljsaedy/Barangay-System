@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div><h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Barangay Officials & Staff</h1><p class="text-slate-500 mt-1">Management of active terms and administrative personnel for Barangay New Era.</p></div>
    @if(auth()->user()->role == 'Admin')
    <button onclick="addOfficial()" class="bg-blue-800 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-blue-700 transition-all flex items-center shrink-0"><i class="fa-solid fa-user-plus mr-2 text-lg"></i><span>Add Official</span></button>
    @endif
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 overflow-hidden"><table id="officials-table" class="w-full text-left"><thead><tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-widest font-black"><th class="px-4 py-4 border-b">Full Name</th><th class="px-4 py-4 border-b">Position</th><th class="px-4 py-4 border-b">Term Start</th><th class="px-4 py-4 border-b">Term End</th><th class="px-4 py-4 border-b">Status</th><th class="px-4 py-4 border-b">Action</th></tr></thead><tbody class="text-sm"></tbody></table></div>

@if(auth()->user()->role == 'Admin')
<div class="mt-16 mb-6"><h2 class="text-xl font-black text-slate-400 uppercase tracking-widest flex items-center"><i class="fa-solid fa-user-slash mr-2"></i> Archived Personnel</h2></div>
<div class="bg-slate-100 rounded-2xl border border-slate-200 shadow-inner p-6 overflow-hidden opacity-80"><table id="trashed-table" class="w-full text-left"><thead><tr class="text-slate-400 text-[10px] uppercase tracking-widest font-black"><th>Name</th><th>Position</th><th>Deleted At</th><th class="text-right">Options</th></tr></thead><tbody class="text-xs"></tbody></table></div>
@endif

@if(auth()->user()->role == 'Admin')
<div id="official-modal" class="fixed inset-0 bg-slate-900/50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden mt-12">
        <div class="bg-blue-800 px-6 py-4 flex justify-between items-center text-white shrink-0"><h3 class="font-bold" id="modal-title">Official Profile</h3><button onclick="closeModal()"><i class="fa-solid fa-xmark text-xl"></i></button></div>
        <form id="official-form" class="p-6 space-y-4">@csrf<input type="hidden" name="official_id" id="official_id">
            <div class="grid grid-cols-3 gap-2"><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">First Name</label><input type="text" name="first_name" id="off_first_name" class="w-full border rounded-lg px-3 py-2 outline-none focus:border-blue-500" required></div><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">M.I.</label><input type="text" name="middle_initial" id="off_middle_initial" maxlength="1" class="w-full border rounded-lg px-3 py-2 outline-none focus:border-blue-500"></div><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Last Name</label><input type="text" name="last_name" id="off_last_name" class="w-full border rounded-lg px-3 py-2 outline-none focus:border-blue-500" required></div></div>
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Position</label><select name="position" id="off_position" class="w-full border rounded-lg px-3 py-2 outline-none" required><option value="Punong Barangay">Punong Barangay</option><option value="Barangay Kagawad">Barangay Kagawad</option><option value="SK Chairperson">SK Chairperson</option><option value="Barangay Secretary">Barangay Secretary</option><option value="Barangay Treasurer">Barangay Treasurer</option></select></div>
            <div class="grid grid-cols-2 gap-4"><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Term Start</label><input type="date" name="term_start" id="off_term_start" class="w-full border rounded-lg px-3 py-2 outline-none" required></div><div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Term End</label><input type="date" name="term_end" id="off_term_end" class="w-full border rounded-lg px-3 py-2 outline-none" required></div></div>
            <div class="flex justify-end pt-4"><button type="submit" class="bg-blue-800 text-white px-8 py-2 rounded-lg font-bold">SAVE OFFICIAL</button></div>
        </form>
    </div>
</div>
@endif

@push('scripts')
<script>
    var table, trashedTable;
    $(document).ready(function() {
        table = $('#officials-table').DataTable({
            processing: true, serverSide: true, ajax: "{{ route('officials.data') }}",
            columns: [ { data: 'full_name', class: 'font-bold' }, { data: 'position' }, { data: 'term_start', render: d => moment(d).format('MMM DD, YYYY') }, { data: 'term_end', render: d => moment(d).format('MMM DD, YYYY') }, { data: 'status', render: d => `<span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase ${d=='Active'?'text-green-600 bg-green-50':'text-slate-400 bg-slate-50'}">${d}</span>`, class: 'text-center' }, { data: 'action', orderable: false, searchable: false } ]
        });

        if($('#trashed-table').length) {
            trashedTable = $('#trashed-table').DataTable({
                processing: true, serverSide: true, ajax: "{{ route('officials.trashed') }}",
                columns: [ { data: 'full_name', class: 'font-bold' }, { data: 'position' }, { data: 'deleted_at' }, { data: 'action', class: 'text-right' } ]
            });
        }

        $('#official-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({ url: "{{ route('officials.store') }}", method: "POST", data: $(this).serialize(), success: () => { closeModal(); table.ajax.reload(null, false); } });
        });
    });

    function restoreOfficial(id) { $.post("/officials/restore/"+id, {_token:"{{csrf_token()}}"}, () => { table.ajax.reload(); trashedTable.ajax.reload(); }); }
    function forceDeleteOfficial(id) { if(confirm("Permanently remove?")) $.ajax({ url: "/officials/force-delete/"+id, type:'DELETE', data:{_token:"{{csrf_token()}}"}, success:()=> trashedTable.ajax.reload() }); }
    function addOfficial() { $('#official-form')[0].reset(); $('#official_id').val(''); $('#modal-title').text('Add Official'); $('#official-modal').removeClass('hidden'); }
    function editOfficial(id) { $.get("/officials/edit/"+id, d => { $('#official_id').val(d.id); $('#off_first_name').val(d.first_name); $('#off_middle_initial').val(d.middle_initial); $('#off_last_name').val(d.last_name); $('#off_position').val(d.position); $('#off_term_start').val(d.term_start); $('#off_term_end').val(d.term_end); $('#official-modal').removeClass('hidden'); }); }
    function deleteOfficial(id) { if(confirm("Archive?")) $.ajax({ url: "/officials/delete/"+id, type:'DELETE', data:{_token:"{{csrf_token()}}"}, success:()=>{ table.ajax.reload(null,false); trashedTable.ajax.reload(); } }); }
    function closeModal() { $('#official-modal').addClass('hidden'); }
</script>
@endpush
@endsection
