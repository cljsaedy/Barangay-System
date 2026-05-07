@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
    <div>
        <a href="{{ route('committees.index') }}" class="text-blue-600 text-sm font-bold uppercase tracking-widest mb-2 block hover:underline"><i class="fa-solid fa-arrow-left mr-1"></i> Committees Hub</a>
        <h1 class="text-4xl font-black text-slate-800 tracking-tight">{{ $committee->name }}</h1>
        <p class="text-slate-500 font-medium">Monitoring Performance and Records</p>
    </div>

    <!-- Assign button only for Admin -->
    <form action="{{ route('committees.update_chair', $committee->id) }}" method="POST" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-end gap-3 w-full md:w-auto">
        @csrf
        <div class="flex-1">
            <label class="block text-[10px] font-black text-slate-400 uppercase mb-1 tracking-tighter">Assigned Chairperson</label>
            <select name="chairperson_id" class="w-full bg-slate-50 border-none rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none" {{ auth()->user()->role !== 'Admin' ? 'disabled' : '' }}>
                <option value="">-- No Chairperson --</option>
                @foreach($officials as $off)
                    <option value="{{ $off->id }}" {{ $committee->chairperson_id == $off->id ? 'selected' : '' }}>{{ $off->full_name }}</option>
                @endforeach
            </select>
        </div>
        @if(auth()->user()->role == 'Admin')
        <button type="submit" class="bg-blue-800 text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-blue-900 transition-colors">Assign</button>
        @endif
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Entry form hidden for Secretary -->
    <div class="lg:col-span-1 space-y-6">
        @if(auth()->user()->role !== 'Secretary')
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center" id="form-title"><i class="fa-solid fa-file-circle-plus mr-2 text-blue-600"></i> Log New Entry</h2>
            <form id="record-form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="committee_id" value="{{ $committee->id }}">
                <input type="hidden" name="record_id" id="record_id">
                <div class="space-y-4">
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Entry Category</label><select name="record_type" id="record_type" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-blue-500 bg-slate-50" required>
                        @foreach($types as $type)<option value="{{ $type }}">{{ $type }}</option>@endforeach
                    </select></div>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Title</label><input type="text" name="title" id="title" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-blue-500" required></div>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Date</label><input type="date" name="date_recorded" id="date_recorded" value="{{ date('Y-m-d') }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-blue-500" required></div>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Details</label><textarea name="details" id="details" rows="4" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-blue-500"></textarea></div>
                    <div class="p-4 bg-blue-50 rounded-2xl border border-dashed border-blue-200">
                        <label class="block text-xs font-bold text-blue-600 uppercase mb-2">Evidence Attachment</label>
                        <input type="file" name="attachment" class="text-xs text-slate-500 w-full cursor-pointer">
                    </div>
                    <button type="submit" id="save-btn" class="w-full bg-slate-800 text-white font-bold py-4 rounded-2xl hover:bg-black transition-all">Save Record</button>
                    <button type="button" onclick="resetRecordForm()" id="cancel-edit" class="w-full text-slate-400 font-bold hidden py-2 text-sm uppercase">Cancel Edit</button>
                </div>
            </form>
        </div>
        @else
        <div class="bg-blue-50 p-8 rounded-3xl border border-blue-100 text-center"><i class="fa-solid fa-circle-info text-blue-400 text-3xl mb-4"></i><p class="text-blue-800 font-bold">View Only Mode</p><p class="text-blue-600 text-xs mt-2">You can view and audit reports but cannot add or edit entries.</p></div>
        @endif
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-xl font-bold text-slate-800 mb-6 uppercase tracking-widest text-xs">Records Archive</h2>
            <table id="records-table" class="w-full text-left">
                <thead><tr class="text-[10px] uppercase text-slate-400 font-black border-b border-slate-100"><th class="pb-4 px-2">Date</th><th class="pb-4 px-2">Category</th><th class="pb-4 px-2">Title</th><th class="pb-4 px-2 text-right">Action</th></tr></thead>
                <tbody class="text-sm text-slate-700"></tbody>
            </table>
        </div>
    </div>
</div>

<div id="preview-modal" class="fixed inset-0 bg-slate-900/50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl overflow-hidden flex flex-col max-h-[85vh] mt-12">
        <div class="bg-blue-800 px-6 py-4 flex justify-between items-center text-white shrink-0"><h3 class="font-bold text-xs uppercase tracking-widest" id="preview-title">Details</h3><button onclick="$('#preview-modal').addClass('hidden')"><i class="fa-solid fa-xmark text-xl"></i></button></div>
        <div class="p-8 overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-8 text-sm">
            <div><h4 class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-2">Narrative</h4><p id="preview-details" class="text-slate-700 leading-relaxed text-justify bg-slate-50 p-4 rounded-2xl border border-slate-100"></p><div class="mt-6"><span class="block text-[9px] font-bold text-slate-400 uppercase">Category</span><span id="preview-category" class="font-bold text-slate-700"></span></div></div>
            <div id="preview-attachment-container" class="flex flex-col items-center justify-center bg-slate-900 rounded-3xl min-h-[300px] text-white p-4 text-center"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#records-table').DataTable({
            processing: true, serverSide: true,
            ajax: "{{ route('committees.records.data', $committee->id) }}",
            columns: [
                { data: 'date_recorded', render: function(data){ return moment(data).format('MMM DD, YYYY'); } },
                { data: 'record_type', render: function(data){ return `<span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase">${data}</span>`; }},
                { data: 'title', class: 'font-bold' },
                { data: 'action', orderable: false, searchable: false, class: 'text-right' },
            ]
        });

        $('#record-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                url: "{{ route('committees.records.store') }}",
                method: "POST", data: formData, contentType: false, processData: false,
                success: function() { resetRecordForm(); table.ajax.reload(); }
            });
        });
    });

    function viewRecordDetails(id) {
        $.get("/committees/record/show/" + id, function(data) {
            $('#preview-title').text(data.title);
            $('#preview-details').text(data.details || 'No narrative.');
            $('#preview-category').text(data.record_type);
            let mediaHtml = '<p class="text-slate-500 italic text-xs uppercase">No attachment.</p>';
            if (data.attachment_path) {
                let ext = data.attachment_path.split('.').pop().toLowerCase();
                let url = "/storage/" + data.attachment_path;
                if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) mediaHtml = `<img src="${url}" class="max-w-full max-h-[400px] rounded-2xl">`;
                else if (['mp4', 'mov'].includes(ext)) mediaHtml = `<video controls class="max-w-full max-h-[400px]"><source src="${url}" type="video/mp4"></video>`;
                else mediaHtml = `<a href="${url}" target="_blank" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold uppercase text-[10px]">Open File</a>`;
            }
            $('#preview-attachment-container').html(mediaHtml);
            $('#preview-modal').removeClass('hidden');
        });
    }

    function editRecord(id) {
        $.get("/committees/record/edit/" + id, function(data) {
            $('#form-title').html('<i class="fa-solid fa-pen-to-square mr-2 text-amber-500"></i> Edit Entry');
            $('#record_id').val(data.id); $('#record_type').val(data.record_type); $('#title').val(data.title);
            $('#date_recorded').val(data.date_recorded); $('#details').val(data.details);
            $('#save-btn').text('Update').addClass('bg-amber-600').removeClass('bg-slate-800');
            $('#cancel-edit').removeClass('hidden');
        });
    }

    function resetRecordForm() {
        $('#record-form')[0].reset(); $('#record_id').val('');
        $('#form-title').html('<i class="fa-solid fa-file-circle-plus mr-2 text-blue-600"></i> Log New Entry');
        $('#save-btn').text('Save Record').addClass('bg-slate-800').removeClass('bg-amber-600');
        $('#cancel-edit').addClass('hidden');
    }

    function deleteRecord(id) {
        if(confirm("Delete record?")) {
            $.ajax({ url: "/committees/record/delete/" + id, type: 'DELETE', data: { _token: "{{ csrf_token() }}" }, success: function() { $('#records-table').DataTable().ajax.reload(); } });
        }
    }
</script>
@endpush
@endsection
