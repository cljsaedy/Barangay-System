@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center no-print">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Demographic Reports & Analytics</h1>
        <p class="text-slate-500 mt-1">Comprehensive population analysis and statistical summaries for Barangay New Era.</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('reports.excel') }}" class="bg-green-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-green-800 transition-all flex items-center">
            <i class="fa-solid fa-file-csv mr-2"></i>
            <span>Export CSV</span>
        </a>
        <button onclick="window.print()" class="bg-blue-800 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-blue-900 transition-all flex items-center">
            <i class="fa-solid fa-file-pdf mr-2"></i>
            <span>Generate PDF</span>
        </button>
    </div>
</div>

<!-- Print-Only Header -->
<div class="hidden print:block text-center mb-10 border-b-2 border-slate-800 pb-6">
    <h2 class="text-xl font-bold uppercase">Republic of the Philippines</h2>
    <h3 class="text-lg">Quezon City, Metro Manila</h3>
    <h1 class="text-3xl font-black uppercase text-blue-900">Barangay New Era</h1>
    <p class="text-sm font-bold mt-2 uppercase tracking-widest underline">Official Demographic Population Report</p>
    <p class="text-xs italic mt-1 text-slate-500">Report generated on {{ date('F d, Y h:i A') }}</p>
</div>

<!-- Population Overview Grid -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm text-center border-l-4 border-l-blue-600">
        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Population</p>
        <p class="text-3xl font-black text-slate-800">{{ number_format($totalPopulation) }}</p>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm text-center border-l-4 border-l-indigo-600">
        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Registered Voters</p>
        <p class="text-3xl font-black text-blue-700">{{ number_format($voterData['Voters']) }}</p>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm text-center border-l-4 border-l-blue-400">
        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Male Residents</p>
        <p class="text-3xl font-black text-slate-800">{{ number_format($genderData['Male']) }}</p>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm text-center border-l-4 border-l-pink-400">
        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Female Residents</p>
        <p class="text-3xl font-black text-slate-800">{{ number_format($genderData['Female']) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
    <!-- Chart: Gender -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
        <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6 text-center">Gender Summary</h3>
        <canvas id="genderChart" height="250"></canvas>
    </div>

    <!-- Chart: Voters -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
        <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6 text-center">Voter Participation</h3>
        <canvas id="voterChart" height="250"></canvas>
    </div>

    <!-- Chart: Age -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
        <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6 text-center">Age Group Brackets</h3>
        <canvas id="ageChart" height="250"></canvas>
    </div>
</div>

<!-- Population Table -->
<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden mb-12">
    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
        <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Residency Status Distribution</h2>
        <span class="text-[10px] font-bold text-slate-400 uppercase">Barangay New Era Data</span>
    </div>
    <table class="w-full text-left">
        <thead>
            <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                <th class="p-6">Resident Status</th>
                <th class="p-6 text-center">Total Count</th>
                <th class="p-6 text-right">Percentage</th>
            </tr>
        </thead>
        <tbody class="text-slate-700">
            @foreach($statusData as $label => $val)
            <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                <td class="p-6">
                    <div class="flex items-center">
                        <div class="w-2 h-2 rounded-full mr-3 {{ $label == 'Active' ? 'bg-green-500' : ($label == 'Deceased' ? 'bg-red-500' : 'bg-amber-500') }}"></div>
                        <span class="font-bold text-slate-800">{{ $label }} Status</span>
                    </div>
                </td>
                <td class="p-6 text-center font-black text-lg">{{ number_format($val) }}</td>
                <td class="p-6 text-right text-slate-400 font-bold">
                    {{ $totalPopulation > 0 ? round(($val / $totalPopulation) * 100, 1) : 0 }}%
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const fontStyle = { family: 'Outfit', weight: 'bold', size: 11 };

    // 1. Gender Distribution (Doughnut)
    new Chart(document.getElementById('genderChart'), {
        type: 'doughnut',
        data: {
            labels: ['Male', 'Female'],
            datasets: [{
                data: [{{ $genderData['Male'] }}, {{ $genderData['Female'] }}],
                backgroundColor: ['#2563eb', '#f472b6'],
                borderWidth: 0,
                hoverOffset: 20
            }]
        },
        options: {
            cutout: '80%',
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 25, font: fontStyle } } }
        }
    });

    // 2. Voter Status (Pie)
    new Chart(document.getElementById('voterChart'), {
        type: 'pie',
        data: {
            labels: ['Registered Voters', 'Non-Voters'],
            datasets: [{
                data: [{{ $voterData['Voters'] }}, {{ $voterData['Non-Voters'] }}],
                backgroundColor: ['#4f46e5', '#f1f5f9'],
                borderColor: '#e2e8f0',
                borderWidth: 1
            }]
        },
        options: {
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 25, font: fontStyle } } }
        }
    });

    // 3. Age Brackets (Bar)
    new Chart(document.getElementById('ageChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($ageBrackets)) !!},
            datasets: [{
                data: {!! json_encode(array_values($ageBrackets)) !!},
                backgroundColor: '#1e40af',
                borderRadius: 12,
                barThickness: 25
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false }, ticks: { font: fontStyle } },
                x: { grid: { display: false }, ticks: { font: fontStyle } }
            }
        }
    });
</script>

<style>
@media print {
    .no-print { display: none !important; }
    body { background-color: white !important; }
    .bg-watermark { display: none !important; }
    .shadow-sm { box-shadow: none !important; border: 1px solid #eee !important; }
    main { padding-top: 0 !important; }
    canvas { max-width: 200px !important; margin: 0 auto; }
}
</style>
@endpush
@endsection
