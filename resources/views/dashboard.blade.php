@extends('layouts.app')

@section('content')
<!-- Hero Welcome Section -->
<div class="mb-10 flex flex-col md:flex-row justify-between items-center bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden relative">
    <div class="relative z-10">
        <h1 class="text-4xl font-black text-slate-800 tracking-tight">Barangay New Era</h1>
        <p class="text-blue-600 font-bold uppercase tracking-widest text-sm mt-1">Management Information System</p>
        <div class="flex items-center mt-6 text-slate-500 font-medium">
            <i class="fa-solid fa-calendar-day mr-2 text-blue-500"></i>
            <span>{{ date('l, F d, Y') }}</span>
            <span class="mx-3 text-slate-300">|</span>
            <i class="fa-solid fa-clock mr-2 text-blue-500"></i>
            <span id="liveClock">{{ date('h:i A') }}</span>
        </div>
    </div>
    <div class="mt-6 md:mt-0 relative z-10 flex gap-6 items-center">
        <div class="text-right">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">Current Session</p>
            <p class="text-slate-700 font-black flex items-center justify-end">
                <span class="relative flex h-2 w-2 mr-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600"></span>
                </span>
                Logged in: <span class="text-blue-600 ml-1">{{ auth()->user()->name }}</span>
            </p>
        </div>
        <img src="{{ asset('logo.png') }}" class="h-20 w-auto opacity-20 md:opacity-100" alt="Logo">
    </div>
</div>

<!-- Key Performance Indicators -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between group hover:border-blue-500 transition-all">
        <div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Population</p>
            <p class="text-3xl font-black text-slate-800">{{ number_format($stats['residents']) }}</p>
        </div>
        <div class="bg-blue-50 p-4 rounded-2xl group-hover:bg-blue-600 group-hover:text-white transition-all">
            <i class="fa-solid fa-users text-xl"></i>
        </div>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between group hover:border-indigo-500 transition-all">
        <div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Households</p>
            <p class="text-3xl font-black text-slate-800">{{ number_format($stats['households']) }}</p>
        </div>
        <div class="bg-indigo-50 p-4 rounded-2xl group-hover:bg-indigo-600 group-hover:text-white transition-all">
            <i class="fa-solid fa-house-user text-xl"></i>
        </div>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between group hover:border-amber-500 transition-all">
        <div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Active Cases</p>
            <p class="text-3xl font-black text-slate-800">{{ number_format($stats['blotters']) }}</p>
        </div>
        <div class="bg-amber-50 p-4 rounded-2xl group-hover:bg-amber-600 group-hover:text-white transition-all">
            <i class="fa-solid fa-gavel text-xl"></i>
        </div>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between group hover:border-green-500 transition-all">
        <div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Issued Permits</p>
            <p class="text-3xl font-black text-slate-800">{{ number_format($stats['permits']) }}</p>
        </div>
        <div class="bg-green-50 p-4 rounded-2xl group-hover:bg-green-600 group-hover:text-white transition-all">
            <i class="fa-solid fa-file-contract text-xl"></i>
        </div>
    </div>
</div>

<!-- Leadership Showcase -->
<div class="mb-10">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-black text-slate-800 uppercase tracking-tight flex items-center">
            <i class="fa-solid fa-user-tie mr-3 text-blue-600"></i> Barangay Leadership & Staff
        </h2>
        <a href="{{ route('officials.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Manage Officials</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
        @foreach($officials as $official)
        <div class="bg-white p-6 rounded-3xl border {{ $official->position == 'Punong Barangay' ? 'border-blue-500 ring-4 ring-blue-50' : 'border-slate-200' }} shadow-sm text-center">
            <div class="h-16 w-16 bg-blue-100 text-blue-700 rounded-2xl mx-auto mb-4 flex items-center justify-center font-black text-xl shadow-inner shadow-blue-200/50">
                {{ substr($official->first_name, 0, 1) }}{{ substr($official->last_name, 0, 1) }}
            </div>
            <p class="text-sm font-black text-slate-800 line-clamp-1">{{ $official->full_name }}</p>
            <p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest mt-1">{{ $official->position }}</p>
            <div class="mt-3 py-1 px-3 bg-slate-50 rounded-full inline-block">
                <span class="text-[9px] font-black text-slate-400 uppercase">{{ date('Y', strtotime($official->term_start)) }} - {{ date('Y', strtotime($official->term_end)) }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
    <!-- Column 1: Incident Tracker -->
    <div>
        <h3 class="text-lg font-black text-slate-800 mb-6 flex items-center">
            <i class="fa-solid fa-shield-halved mr-3 text-red-500"></i> Recent Incident Blotters
        </h3>
        <div class="space-y-4">
            @forelse($recentBlotters as $blotter)
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-start justify-between">
                <div class="flex items-start">
                    <div class="bg-slate-50 p-3 rounded-xl mr-4">
                        <i class="fa-solid fa-receipt text-slate-400"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800">{{ $blotter->incident_type }}</p>
                        <p class="text-xs text-slate-400 mt-1">Complainant: <span class="text-slate-600 font-medium">{{ $blotter->complainant }}</span></p>
                        <p class="text-[10px] font-bold text-slate-300 uppercase mt-1">{{ date('M d, Y', strtotime($blotter->incident_date)) }}</p>
                    </div>
                </div>
                <span class="text-[9px] font-black px-2 py-1 rounded bg-red-50 text-red-600 uppercase tracking-widest">{{ $blotter->status }}</span>
            </div>
            @empty
            <div class="p-10 text-center bg-slate-50 rounded-3xl border border-dashed border-slate-200">
                <p class="text-slate-400 italic text-sm">No recent incidents recorded.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Column 2: Documentation Archive -->
    <div>
        <h3 class="text-lg font-black text-slate-800 mb-6 flex items-center">
            <i class="fa-solid fa-folder-open mr-3 text-indigo-500"></i> Recent Certificates Issued
        </h3>
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                        <th class="px-6 py-4">Recipient</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4 text-right">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentDocs as $doc)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="text-xs font-bold text-slate-700">{{ $doc->owner_name }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-[10px] font-bold text-blue-600 uppercase">{{ $doc->document_type }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <p class="text-[10px] text-slate-400">{{ $doc->created_at->diffForHumans() }}</p>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-slate-400 italic text-sm">No documents issued yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        let hours = now.getHours();
        let minutes = now.getMinutes();
        let ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12;
        minutes = minutes < 10 ? '0' + minutes : minutes;
        document.getElementById('liveClock').textContent = hours + ':' + minutes + ' ' + ampm;
    }
    setInterval(updateClock, 1000);
</script>
@endsection
