@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Household & Purok Management</h1>
        <p class="text-slate-500 font-medium mt-1">Manage family groups, Purok assignments, and dynamic voter tracking for Barangay New Era.</p>
    </div>
    @if(auth()->user()->role !== 'Committee')
    <button onclick="addHousehold()" class="bg-blue-800 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-blue-700 transition-all flex items-center shrink-0">
        <i class="fa-solid fa-house-chimney-medical mr-2 text-lg"></i>
        <span>Register New Household</span>
    </button>
    @endif
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 text-center">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-blue-600">
        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Registered Households</p>
        <p class="text-3xl font-black text-slate-800" id="stat-total-hh">{{ number_format($stats['total_households']) }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-orange-500">
        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Barangay Voters</p>
        <p class="text-3xl font-black text-slate-800" id="stat-total-voters">{{ number_format($stats['total_voters']) }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 overflow-hidden">
    <table id="household-table" class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-widest font-black">
                <th class="px-4 py-4 border-b">HH Number</th>
                <th class="px-4 py-4 border-b">Purok / Zone</th>
                <th class="px-4 py-4 border-b">Head of Family</th>
                <th class="px-4 py-4 border-b text-center">Members</th>
                <th class="px-4 py-4 border-b text-center">Voters</th>
                <th class="px-4 py-4 border-b">Purok Leader</th>
                <th class="px-4 py-4 border-b">Action</th>
            </tr>
        </thead>
        <tbody class="text-sm"></tbody>
    </table>
</div>

<!-- Manage Members Modal -->
<div id="members-modal" class="fixed inset-0 bg-slate-900/50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden mt-12">
        <div class="bg-indigo-800 px-6 py-4 flex justify-between items-center text-white shrink-0">
            <h3 class="font-bold uppercase tracking-widest text-xs">Family Member Management</h3>
            <button onclick="$('#members-modal').addClass('hidden')"><i class="fa-solid fa-xmark text-xl"></i></button>
        </div>
        <div class="p-6">
            @if(auth()->user()->role !== 'Committee')
            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200 mb-6">
                <h4 class="text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest text-center">Link Resident to Household</h4>
                <form id="add-member-form" class="space-y-3">
                    <input type="hidden" name="household_id" id="member_hh_id">
                    <div class="flex flex-col md:flex-row gap-3">
                        <div class="flex-1">
                            <select id="available_residents_select" class="select2-members w-full"></select>
                        </div>
                        <input type="text" id="member_relationship" placeholder="Relationship" class="md:w-32 border border-slate-200 rounded-lg px-3 py-2 outline-none text-sm focus:border-indigo-500">
                        <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-bold hover:bg-indigo-700 transition-colors">Add</button>
                    </div>
                </form>
            </div>
            @endif

            <div class="max-h-[300px] overflow-y-auto">
                <table class="w-full text-left">
                    <thead class="text-[10px] uppercase text-slate-400 font-bold border-b">
                        <tr><th class="pb-2">Full Name</th><th class="pb-2">Relation</th><th class="pb-2 text-right">Action</th></tr>
                    </thead>
                    <tbody id="members-list-table" class="divide-y divide-slate-50"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->role !== 'Committee')
<!-- Register HH Modal -->
<div id="household-modal" class="fixed inset-0 bg-slate-900/50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden mt-12">
        <div class="bg-blue-800 px-6 py-4 flex justify-between items-center text-white shrink-0">
            <h3 class="font-bold" id="modal-title">Household Registration</h3>
            <button onclick="closeModal()"><i class="fa-solid fa-xmark text-xl"></i></button>
        </div>
        <form id="household-form" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="household_id" id="household_id">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">HH Number</label>
                    <div class="flex">
                        <span class="bg-slate-100 border border-r-0 border-slate-200 px-3 py-2 rounded-l-lg text-slate-400 font-bold text-sm">HH-</span>
                        <input type="text" name="household_number" id="hh_num" class="w-full border border-slate-200 rounded-r-lg px-3 py-2 outline-none focus:border-blue-500" placeholder="001" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Purok</label>
                    <div class="flex">
                        <span class="bg-slate-100 border border-r-0 border-slate-200 px-3 py-2 rounded-l-lg text-slate-400 font-bold text-sm">Purok</span>
                        <input type="text" name="purok_name" id="p_name" class="w-full border border-slate-200 rounded-r-lg px-3 py-2 outline-none focus:border-blue-500" placeholder="1" required>
                    </div>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Head of Family</label>
                <select name="head_of_family_id" id="head_id" class="w-full select2-modal" required></select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Purok Leader</label>
                <input type="text" name="purok_leader" id="p_leader" class="w-full border border-slate-200 rounded-lg px-3 py-2 outline-none focus:border-blue-500">
            </div>
            <div class="flex justify-end pt-4">
                <button type="submit" id="save-btn" class="bg-blue-800 text-white px-8 py-2 rounded-lg font-bold hover:bg-blue-900 shadow-md transition-all">Save Household</button>
            </div>
        </form>
    </div>
</div>
@endif

@push('scripts')
<script>
    var table;
    const currentRole = "{{ auth()->user()->role }}";

    $(document).ready(function() {
        table = $('#household-table').DataTable({
            processing: true, serverSide: true,
            ajax: "{{ route('households.data') }}",
            columns: [
                { data: 'household_number', class: 'font-bold text-blue-800' },
                { data: 'purok_name' },
                { data: 'head_name' },
                { data: 'total_members', class: 'text-center font-bold' },
                { data: 'total_voters', class: 'text-center text-indigo-600 font-bold' },
                { data: 'purok_leader' },
                { data: 'action', orderable: false, searchable: false },
            ]
        });

        $('.select2-modal').select2({ width: '100%', dropdownParent: $('#household-modal') });
        $('.select2-members').select2({ width: '100%', dropdownParent: $('#members-modal'), placeholder: "-- Search Resident Name --" });

        $('#household-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('households.store') }}",
                method: "POST", data: $(this).serialize(),
                success: function() { closeModal(); table.ajax.reload(null, false); }
            });
        });

        $('#add-member-form').on('submit', function(e) {
            e.preventDefault();
            let resId = $('#available_residents_select').val();
            let hhId = $('#member_hh_id').val();
            let rel = $('#member_relationship').val();

            if(!resId) { alert("Please select a resident."); return; }

            $.ajax({
                url: "{{ route('households.add_member') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    resident_id: resId,
                    household_id: hhId,
                    relationship: $('#member_relationship').val()
                },
                success: function() {
                    $('#member_relationship').val('');
                    manageMembers(hhId);
                    table.ajax.reload(null, false);
                }
            });
        });
    });

    function manageMembers(id) {
        $('#member_hh_id').val(id);
        $.get("/households/members/" + id, function(data) {
            let rows = '';
            data.members.forEach(m => {
                let removeBtn = '';
                if (currentRole !== 'Committee') {
                    if (m.relationship !== 'Head of Family') {
                        removeBtn = `<button onclick="removeMember(${m.id}, ${id})" class="text-red-500 text-xs font-bold hover:text-red-700 transition">Remove</button>`;
                    } else {
                        removeBtn = `<span class="text-[9px] text-slate-300 uppercase font-black">Primary Head</span>`;
                    }
                } else {
                    removeBtn = `<span class="text-[9px] text-slate-300 uppercase italic">Locked</span>`;
                }

                let voter = m.is_voter ? '<span class="text-[9px] bg-blue-50 text-blue-600 px-1 py-0.5 rounded font-bold ml-2">VOTER</span>' : '';
                let mi = m.middle_initial ? m.middle_initial + '. ' : '';

                rows += `<tr class="hover:bg-slate-50 transition-colors">
                    <td class="py-3 text-sm font-semibold text-slate-700">${m.first_name} ${mi}${m.last_name} ${voter}</td>
                    <td class="py-3 text-xs italic text-slate-400 font-medium">${m.relationship}</td>
                    <td class="py-3 text-right">${removeBtn}</td>
                </tr>`;
            });
            $('#members-list-table').html(rows);

            let options = '<option value="">-- Search Resident Name --</option>';
            data.available.forEach(r => {
                let mi = r.middle_initial ? r.middle_initial + '. ' : '';
                options += `<option value="${r.id}">${r.first_name} ${mi}${r.last_name}</option>`;
            });
            $('#available_residents_select').html(options).trigger('change');

            $('#members-modal').removeClass('hidden');
        });
    }

    function removeMember(residentId, hhId) {
        if (confirm("Unlink this resident from the household?")) {
            $.ajax({
                url: "{{ url('/households/remove-member') }}/" + residentId,
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    _method: "DELETE"
                },
                success: function(response) {
                    alert(response.success || "Member removed.");
                    manageMembers(hhId);
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    console.log(xhr.responseText);

                    let message = "Failed to remove member.";

                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        message = xhr.responseJSON.error;
                    }

                    alert(message);
                }
            });
        }
    }

    function refreshHeadDropdown(selectedId = null) {
        $.get("/households/members/0", function(data) {
            let options = '<option value="">-- Search Available Resident --</option>';
            data.available.forEach(r => {
                let mi = r.middle_initial ? r.middle_initial + '. ' : '';
                let sel = (r.id == selectedId) ? 'selected' : '';
                options += `<option value="${r.id}" ${sel}>${r.first_name} ${mi}${r.last_name}</option>`;
            });
            $('#head_id').html(options).trigger('change');
        });
    }

    function addHousehold() {
        $('#household-form')[0].reset();
        $('#household_id').val('');
        refreshHeadDropdown();
        $('#household-modal').removeClass('hidden');
    }

    function editHousehold(id) {
        $.get("/households/edit/" + id, function(data) {
            $('#modal-title').text('Edit Household Details');
            $('#household_id').val(data.household.id);
            $('#hh_num').val(data.household.household_number.replace('HH-', ''));
            $('#p_name').val(data.household.purok_name.replace('Purok ', ''));
            $('#p_leader').val(data.household.purok_leader);

            let options = '<option value="">-- Choose Resident --</option>';
            data.available.forEach(r => {
                let mi = r.middle_initial ? r.middle_initial + '. ' : '';
                let selected = (r.id == data.household.head_of_family_id) ? 'selected' : '';
                options += `<option value="${r.id}" ${selected}>${r.first_name} ${mi}${r.last_name}</option>`;
            });
            $('#head_id').html(options).trigger('change');
            $('#household-modal').removeClass('hidden');
        });
    }

    function deleteHousehold(id) {
        if(confirm("Permanently delete this household? All members will be unlinked.")) {
            $.ajax({
                url: "/households/delete/" + id,
                type: 'DELETE',
                data: { _token: "{{ csrf_token() }}" },
                success: function() { table.ajax.reload(null, false); }
            });
        }
    }

    function closeModal() { $('#household-modal').addClass('hidden'); }
</script>
@endpush
@endsection
