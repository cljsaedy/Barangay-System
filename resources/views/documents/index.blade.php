@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Barangay Document Issuance</h1>
    <p class="text-slate-500 mt-1">Generate official certifications and maintain a secure archive for Barangay New Era.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-slate-800 mb-4" id="form-title">Issue New Document</h2>
            <form id="doc-form">
                @csrf
                <input type="hidden" name="document_id" id="document_id">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Document Type</label>
                        <select name="type" id="doc_type" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none focus:border-blue-500 bg-slate-50" required onchange="toggleInputs()">
                            <option value="indigency">Certificate of Indigency</option>
                            <option value="residency">Certificate of Residency</option>
                            <option value="clearance">Barangay Clearance</option>
                            <option value="goodmoral">Certificate of Good Moral Character</option>
                            <option value="business">Certificate of Business Clearance</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Signing Official</label>
                        <select name="official_id" id="official_id" class="w-full select2" required>
                            @foreach($officials as $off)<option value="{{ $off->id }}">{{ $off->full_name }}</option>@endforeach
                        </select>
                    </div>
                    <div id="resident_selection_wrapper">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Select Resident</label>
                        <select name="resident_id" id="resident_id" class="w-full select2">
                            <option value="">-- Search Resident Name --</option>
                            @foreach($residents as $res)<option value="{{ $res->id }}">{{ $res->full_name }}</option>@endforeach
                        </select>
                    </div>
                    <div id="owner_name_wrapper" class="hidden">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Business Owner Name</label>
                        <input type="text" name="owner_name" id="owner_name" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none focus:border-blue-500" placeholder="Enter Full Name">
                    </div>
                    <div id="business_fields" class="hidden space-y-4 pt-2 border-t">
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Business Name</label><input type="text" name="business_name" id="business_name" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none focus:border-blue-500"></div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Business Location</label><input type="text" name="business_address" id="business_address" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none focus:border-blue-500"></div>
                    </div>
                    <div id="purpose_field" class="hidden">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Purpose</label>
                        <input type="text" name="purpose" id="purpose" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none focus:border-blue-500">
                    </div>
                    <button type="submit" id="save-doc-btn" class="w-full bg-blue-800 text-white font-bold py-3 rounded-xl hover:bg-blue-900 transition-all mt-4 text-sm uppercase">Save & View Print</button>
                    <button type="button" onclick="resetDocForm()" class="w-full text-slate-400 font-bold py-2 mt-2 hidden" id="cancel-edit">Cancel Edit</button>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-blue-50 rounded-2xl border border-blue-100 p-8 flex flex-col justify-center h-full">
            <h3 class="text-blue-800 font-bold text-xl mb-4 text-center uppercase tracking-widest">S.O.P.</h3>
            <ul class="text-blue-700/80 space-y-3 list-disc list-inside text-sm font-medium">
                <li>Verify the resident's profile in the database before issuing certifications.</li>
                <li>Ensure the correct Signing Official is selected to maintain document validity.</li>
                <li>System archives every transaction for transparency.</li>
            </ul>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 overflow-hidden">
    <h2 class="text-xl font-bold text-slate-800 mb-6">Issued Documents Registry</h2>
    <table id="issued-docs-table" class="w-full text-left">
        <thead>
            <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-widest font-black">
                <th class="px-4 py-4 border-b">Date Issued</th>
                <th class="px-4 py-4 border-b">Recipient / Owner</th>
                <th class="px-4 py-4 border-b">Document Type</th>
                <th class="px-4 py-4 border-b">Action</th>
            </tr>
        </thead>
        <tbody class="text-sm"></tbody>
    </table>
</div>

@if(auth()->user()->role == 'Admin')
<div class="mt-16 mb-6">
    <h2 class="text-xl font-black text-slate-400 uppercase tracking-widest flex items-center"><i class="fa-solid fa-box-archive mr-2"></i> Trashed Document Logs</h2>
</div>
<div class="bg-slate-100 rounded-2xl border border-slate-200 shadow-inner p-6 overflow-hidden opacity-80">
    <table id="trashed-docs-table" class="w-full text-left">
        <thead>
            <tr class="text-slate-400 text-[10px] uppercase tracking-widest font-black">
                <th class="pb-4">Recipient</th>
                <th class="pb-4">Type</th>
                <th class="pb-4">Deleted At</th>
                <th class="pb-4 text-right">Options</th>
            </tr>
        </thead>
        <tbody class="text-xs"></tbody>
    </table>
</div>
@endif

@push('scripts')
<script>
    var table, trashedTable;
    $(document).ready(function() {
        $('.select2').select2({ width: '100%' });
        toggleInputs();
        table = $('#issued-docs-table').DataTable({
            processing: true, serverSide: true, ajax: "{{ route('documents.data') }}",
            columns: [ { data: 'created_at' }, { data: 'owner_name', class: 'font-bold' }, { data: 'document_type', render: d => `<span class="capitalize font-semibold text-blue-600">${d}</span>` }, { data: 'action', orderable: false } ],
            order: [[0, 'desc']]
        });

        if($('#trashed-docs-table').length) {
            trashedTable = $('#trashed-docs-table').DataTable({
                processing: true, serverSide: true, ajax: "{{ route('documents.trashed') }}",
                columns: [ { data: 'owner_name', class: 'font-bold' }, { data: 'document_type' }, { data: 'deleted_at' }, { data: 'action', class: 'text-right' } ]
            });
        }

        $('#doc-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('documents.store') }}",
                method: "POST", data: $(this).serialize(),
                success: function(r) { window.open("/documents/print/" + r.id, '_blank'); table.ajax.reload(null, false); resetDocForm(); }
            });
        });
    });

    function toggleInputs() {
        const t = $('#doc_type').val();
        $('#resident_selection_wrapper').toggleClass('hidden', t === 'business');
        $('#owner_name_wrapper').toggleClass('hidden', t !== 'business');
        $('#business_fields').toggleClass('hidden', t !== 'business');
        if (t === 'clearance' || t === 'goodmoral') $('#purpose_field').removeClass('hidden');
        else { $('#purpose_field').addClass('hidden'); $('#purpose').val(''); }
    }

    function editDocument(id) {
        $.get("/documents/edit/" + id, function(d) {
            $('#document_id').val(d.id); $('#doc_type').val(d.document_type); $('#official_id').val(d.official_id).trigger('change');
            $('#resident_id').val(d.resident_id).trigger('change'); $('#owner_name').val(d.owner_name); $('#purpose').val(d.purpose);
            $('#business_name').val(d.business_name); $('#business_address').val(d.business_address);
            $('#cancel-edit').removeClass('hidden'); toggleInputs(); window.scrollTo({top: 0, behavior: 'smooth'});
        });
    }

    function resetDocForm() { $('#doc-form')[0].reset(); $('.select2').val(null).trigger('change'); $('#document_id').val(''); $('#cancel-edit').addClass('hidden'); toggleInputs(); }

    function restoreDocument(id) {
        $.post("/documents/restore/" + id, { _token: "{{ csrf_token() }}" }, () => { table.ajax.reload(); trashedTable.ajax.reload(); });
    }

    function forceDeleteDocument(id) {
        if(confirm("Permanently delete log?")) $.ajax({ url: "/documents/force-delete/" + id, type: 'DELETE', data: { _token: "{{ csrf_token() }}" }, success: () => trashedTable.ajax.reload() });
    }

    function deleteDocument(id) {
        if(confirm("Archive this record?")) $.ajax({ url: "/documents/delete/" + id, type: 'DELETE', data: { _token: "{{ csrf_token() }}" }, success: () => { table.ajax.reload(null, false); trashedTable.ajax.reload(); } });
    }
</script>
@endpush
@endsection
