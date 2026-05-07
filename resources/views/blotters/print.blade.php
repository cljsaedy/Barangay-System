<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blotter Report - Case #{{ $blotter->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tinos:wght@400;700&display=swap');
        body { font-family: 'Tinos', serif; background-color: white; }
        @media print {
            .no-print { display: none; }
            .print-area { width: 100%; border: none !important; box-shadow: none !important; margin: 0 !important; padding: 0.5in !important; }
        }
        .print-area { width: 8.5in; min-height: 11in; padding: 0.5in 1in; margin: 20px auto; border: 1px solid #ddd; position: relative; background: white; }
        .header-text { line-height: 1.2; }
        .content-box { border: 1px solid #000; padding: 15px; margin-bottom: 20px; }
        .label { font-weight: bold; text-transform: uppercase; font-size: 0.8rem; color: #444; }
    </style>
</head>
<body class="bg-slate-100">

    <div class="no-print bg-slate-800 text-white p-4 flex justify-between items-center sticky top-0 z-50">
        <span class="font-bold uppercase tracking-widest text-sm">Blotter Report Preview - Case #{{ $blotter->id }}</span>
        <button onclick="window.print()" class="bg-blue-600 px-6 py-2 rounded-lg font-bold hover:bg-blue-500">Print Report</button>
    </div>

    <div class="print-area shadow-xl">
        <div class="flex justify-between items-center border-b-2 border-slate-800 pb-4 mb-10">
            <img src="{{ asset('qc_logo.png') }}" alt="QC Logo" class="h-20 w-24">
            <div class="text-center header-text">
                <h4 class="text-md">Republic of the Philippines</h4>
                <h4 class="text-md">National Capital Region</h4>
                <h4 class="text-md">Municipality of Quezon City</h4>
                <h2 class="text-xl font-bold uppercase text-blue-900">Barangay New Era</h2>
                <h3 class="text-md italic">Office of the Lupong Tagapamayapa</h3>
            </div>
            <img src="{{ asset('logo.png') }}" alt="Brgy Logo" class="h-20 w-24">
        </div>

        <h1 class="text-2xl font-bold text-center underline mb-8 uppercase">Official Blotter Excerpt</h1>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="content-box">
                <p class="label">Case Reference Number</p>
                <p class="text-lg font-bold">BNE-BLT-{{ date('Y') }}-{{ str_pad($blotter->id, 4, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="content-box">
                <p class="label">Incident Type</p>
                <p class="text-lg font-bold">{{ strtoupper($blotter->incident_type) }}</p>
            </div>
        </div>

        <div class="content-box">
            <div class="grid grid-cols-2 border-b border-gray-300 pb-2 mb-2">
                <div>
                    <p class="label">Complainant</p>
                    <p class="text-lg font-bold">{{ strtoupper($blotter->complainant) }}</p>
                </div>
                <div>
                    <p class="label">Respondent</p>
                    <p class="text-lg font-bold">{{ strtoupper($blotter->respondent) }}</p>
                </div>
            </div>
            <div class="grid grid-cols-3">
                <div>
                    <p class="label">Date of Incident</p>
                    <p class="font-bold">{{ \Carbon\Carbon::parse($blotter->incident_date)->format('F j, Y') }}</p>
                </div>
                <div>
                    <p class="label">Time</p>
                    <p class="font-bold">{{ \Carbon\Carbon::parse($blotter->incident_time)->format('h:i A') }}</p>
                </div>
                <div>
                    <p class="label">Status</p>
                    <p class="font-bold text-blue-600">{{ strtoupper($blotter->status) }}</p>
                </div>
            </div>
        </div>

        <div class="content-box min-h-[150px]">
            <p class="label mb-2">Incident Location</p>
            <p class="font-bold mb-4">{{ $blotter->location }}</p>
            <p class="label mb-2">Narrative / Case Details</p>
            <p class="text-justify leading-relaxed">{{ $blotter->details }}</p>
        </div>

        <p class="text-sm italic text-gray-500 mb-20">This excerpt is a true copy of the entries in the Barangay Blotter Book of Barangay New Era, Quezon City.</p>

        <div class="flex justify-between items-end">
            <div class="text-center">
                <div class="w-64 border-b border-black mb-1"></div>
                <p class="text-sm font-bold">Signature of Duty Officer</p>
            </div>

            <div class="text-center">
                <h3 class="text-lg font-bold underline">{{ strtoupper($captainName) }}</h3>
                <p class="text-sm font-bold uppercase">{{ $captainPosition }}</p>
            </div>
        </div>

        <div class="mt-20 text-[10px] text-gray-400 text-center border-t pt-2">
            Generated via Barangay New Era Management System on {{ date('M d, Y h:i A') }}
        </div>
    </div>
</body>
</html>
