<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Business Permit - {{ $permit->permit_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tinos:wght@400;700&display=swap');
        body { font-family: 'Tinos', serif; background-color: white; }

        @media print {
            .no-print { display: none; }
            .print-area { border: none !important; margin: 0 !important; width: 100%; padding: 0.5in !important; }
        }

        .print-area {
            width: 8.5in;
            min-height: 11in;
            padding: 0.5in;
            margin: 20px auto;
            border: 1px solid #ddd;
            position: relative;
            background: white;
        }

        /* Watermark Implementation */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.05;
            width: 400px;
            z-index: 0;
            pointer-events: none;
        }

        .content-layer {
            position: relative;
            z-index: 10;
        }
    </style>
</head>
<body class="bg-slate-100">

    <div class="no-print bg-slate-800 text-white p-4 flex justify-between items-center sticky top-0 z-50">
        <span class="font-bold uppercase text-sm tracking-widest">Business Permit Reference: {{ $permit->permit_number }}</span>
        <button onclick="window.print()" class="bg-blue-600 px-6 py-2 rounded-lg font-bold hover:bg-blue-500 transition-colors">Print Permit</button>
    </div>

    <div class="print-area shadow-xl">
        <!-- Watermark -->
        <img src="{{ asset('logo.png') }}" class="watermark" alt="Watermark">

        <div class="content-layer flex flex-col items-center">
            <!-- Official Header -->
            <div class="flex flex-col items-center mb-10 text-center border-b-2 border-slate-800 pb-4 w-full">
                <img src="{{ asset('logo.png') }}" alt="Brgy Logo" class="h-24 w-24 mb-4">
                <h4 class="text-sm">Republic of the Philippines</h4>
                <h4 class="text-sm">National Capital Region</h4>
                <h4 class="text-sm">Municipality of Quezon City</h4>
                <h4 class="text-lg font-bold uppercase tracking-widest text-blue-900">Barangay New Era</h4>
                <h3 class="text-sm italic">Office of the Punong Barangay</h3>
            </div>

            <div class="text-center w-full">
                <h1 class="text-4xl font-bold text-red-600 tracking-tighter mb-2">BUSINESS PERMIT {{ date('Y') }}</h1>
                <h2 class="text-xl text-red-600 font-bold mb-12 uppercase tracking-widest">NO. <span class="underline">{{ $permit->permit_number }}</span></h2>

                <p class="text-2xl mb-4">Is hereby granted to</p>
                <h2 class="text-4xl font-bold underline mb-10 uppercase">{{ strtoupper($permit->owner_name) }}</h2>

                <p class="text-2xl mb-4">to operate the business of</p>
                <h2 class="text-4xl font-bold underline mb-10 uppercase">{{ strtoupper($permit->business_name) }}</h2>

                <p class="text-xl px-16 italic text-gray-600 mb-16">This permit shall be displayed in a conspicuous place of business and is subject to revocation or cancellation if ordinances are violated.</p>
            </div>

            <div class="w-full mt-auto flex justify-between items-end px-12 pb-10">
                <!-- QR Code Section -->
                <div class="text-center">
                    <div class="mb-2 p-2 bg-white border border-slate-100 inline-block">
                        {!! QrCode::size(120)->generate($qr_url) !!}
                    </div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Scan to Verify Permit</p>
                </div>

                <!-- Signature Section -->
                <div class="text-center">
                    <p class="text-lg mb-16 font-bold">Issued this {{ \Carbon\Carbon::parse($permit->issue_date)->format('jS \d\a\y \o\f F, Y') }}</p>
                    <h3 class="text-2xl font-bold underline">{{ strtoupper($captainName) }}</h3>
                    <p class="text-lg font-bold">{{ $captainPosition }}</p>
                </div>
            </div>

            <div class="w-full px-12 text-sm space-y-1 mt-4">
                <p class="text-slate-500 font-bold uppercase">DATE ISSUED: <span class="text-black">{{ \Carbon\Carbon::parse($permit->issue_date)->format('F j, Y') }}</span></p>
                <p class="text-red-600 font-bold uppercase">EXPIRY DATE: {{ \Carbon\Carbon::parse($permit->expiry_date)->format('F j, Y') }}</p>
            </div>
        </div>
    </div>

</body>
</html>
