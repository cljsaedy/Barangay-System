<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print - {{ strtoupper($type) }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tinos:wght@400;700&display=swap');
        body { font-family: 'Tinos', serif; background-color: white; }
        @media print {
            body { margin: 0; padding: 0; }
            .no-print { display: none; }
            .print-area { width: 100%; border: none !important; box-shadow: none !important; margin: 0 !important; padding: 1in !important; }
        }
        .print-area { width: 8.5in; min-height: 11in; padding: 0.5in 1in; margin: 20px auto; border: 1px solid #ddd; position: relative; background: white; }
        .watermark { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.05; width: 400px; z-index: 0; }
        .content { position: relative; z-index: 10; }
        p { line-height: 1.8; font-size: 1.2rem; text-align: justify; }
        .header-text { line-height: 1.2; }
    </style>
</head>
<body class="bg-slate-100">

    <div class="no-print bg-slate-800 text-white p-4 flex justify-between items-center sticky top-0 z-50">
        <span class="font-bold uppercase tracking-widest text-sm">Barangay New Era Print Preview</span>
        <button onclick="window.print()" class="bg-blue-600 px-6 py-2 rounded-lg font-bold hover:bg-blue-500 transition-colors text-sm uppercase">Click to Print</button>
    </div>

    <div class="print-area shadow-xl">
        <img src="{{ asset('logo.png') }}" class="watermark" alt="Watermark">

        <div class="flex justify-between items-center border-b-2 border-slate-800 pb-4 mb-10">
            <img src="{{ asset('qc_logo.png') }}" alt="QC Logo" class="h-24 w-24">
            <div class="text-center header-text">
                <h4 class="text-lg">Republic of the Philippines</h4>
                <h4 class="text-lg">National Capital Region</h4>
                <h4 class="text-lg">Municipality of Quezon City</h4>
                <h2 class="text-2xl font-bold uppercase tracking-tight text-blue-900">Barangay New Era</h2>
                <h3 class="text-lg italic">Office of the Punong Barangay</h3>
            </div>
            <img src="{{ asset('logo.png') }}" alt="Brgy Logo" class="h-24 w-24">
        </div>

        <div class="content">
            <h1 class="text-3xl font-bold text-center underline mb-16 uppercase">
                @if($type == 'indigency') Certification of Indigency
                @elseif($type == 'residency') Certificate of Residency
                @elseif($type == 'clearance') Barangay Clearance
                @elseif($type == 'goodmoral') Certificate of Good Moral Character
                @elseif($type == 'business') Barangay Business Clearance
                @endif
            </h1>

            <div class="space-y-8">
                @if($type == 'indigency')
                    <p class="indent-12">TO WHOM IT MAY CONCERN:</p>
                    <p class="indent-12">This is to certify that <b>{{ strtoupper($ownerName) }}</b>, is of legal age, Filipino and resident of Barangay New Era, Quezon City is in the list of indigent families of Barangay New Era.</p>
                    <p class="indent-12">This certification is issued for whatever legal purposes it may serve.</p>

                @elseif($type == 'residency')
                    <p class="indent-12">TO WHOM IT MAY CONCERN:</p>
                    <p class="indent-12">This is to certify that <b>{{ strtoupper($ownerName) }}</b>, <b>{{ $resident ? $resident->age : '___' }}</b> years of age, <b>{{ $resident ? $resident->civil_status : '___' }}</b>, a natural born Filipino, is a bonafide resident of Barangay New Era, Quezon City.</p>
                    <p class="indent-12">This further certifies that he/she is a law abiding citizen, of good moral character and reputation. That he/she has no derogatory record or pending case filed against him in this barangay.</p>
                    <p class="indent-12">This certification is issued upon the request of the above-mentioned name for whatever legal intent this may serve.</p>

                @elseif($type == 'clearance')
                    <p class="indent-12">TO WHOM IT MAY CONCERN:</p>
                    <p class="indent-12">This is to certify that <b>{{ strtoupper($ownerName) }}</b>, <b>{{ $resident ? $resident->age : '___' }}</b> years of age, born on <b>{{ $resident ? \Carbon\Carbon::parse($resident->birth_date)->format('F j, Y') : '___' }}</b>, and presently residing at <b>{{ $resident ? $resident->address : '___' }}</b>, Barangay New Era, Quezon City.</p>
                    <p><b>PURPOSE: {{ strtoupper($purpose) }}</b></p>
                    <p class="indent-12">This certification is issued upon the request of <b>{{ strtoupper($ownerName) }}</b> for any legal purpose it may serve.</p>
                    <p><b>REMARKS:</b> NO RECORDS OF ANY OFFENSE AND THAT THE SAID PERSON IS OF GOOD MORAL CHARACTER AND A LAW ABIDING CITIZEN OF THE COMMUNITY.</p>

                @elseif($type == 'goodmoral')
                    <p class="indent-12">TO WHOM IT MAY CONCERN:</p>
                    <p class="indent-12">This is to certify that <b>{{ strtoupper($ownerName) }}</b>, legal of age, a resident of Barangay New Era, Quezon City.</p>
                    <p class="indent-12">It is further certified that he/she is a law abiding citizen and not known to be a member of any subversive organization nor a fugitive from justice and has no pending case filed against him as per records nor available in our office as of this date.</p>
                    <p class="indent-12">This certification is being issued upon the request of the interested for <b>{{ strtoupper($purpose) }}</b> use.</p>

                @elseif($type == 'business')
                    <p class="indent-12 font-bold">TO WHOM IT MAY CONCERN:</p>
                    <p class="indent-12">Pursuant to existing ordinance of this barangay, CLEARANCE is granted to:</p>
                    <div class="text-center my-6">
                        <h2 class="text-2xl font-bold border-b border-slate-900 inline-block px-10">{{ strtoupper($businessName) }}</h2>
                        <p class="text-sm">Name of Business</p>
                    </div>
                    <div class="text-center my-6">
                        <h2 class="text-lg font-bold border-b border-slate-900 inline-block px-10">{{ strtoupper($ownerName) }}</h2>
                        <p class="text-sm">Name of Owner / Applicant</p>
                    </div>
                    <div class="text-center my-6">
                        <h2 class="text-lg font-bold border-b border-slate-900 inline-block px-10">{{ strtoupper($businessAddress) }}</h2>
                        <p class="text-sm">Location / Address of Business</p>
                    </div>
                    <p class="indent-12 text-center">Issued this {{ $date }} at Barangay New Era, Quezon City, Philippines.</p>
                @endif
            </div>

            @if($type != 'business')
                <p class="mt-12 text-center">Issued this {{ $date }} at Barangay New Era, Quezon City.</p>
            @endif

            <div class="mt-24 flex justify-between items-end">
                <div class="text-center">
                    <div class="w-64 border-b border-slate-900 mb-1"></div>
                    <p class="text-sm font-bold uppercase tracking-tighter">
                        @if($type == 'clearance' || $type == 'business') Name and Signature of Applicant
                        @else Name and Signature of Resident @endif
                    </p>
                </div>

                <div class="text-center">
                    <h3 class="text-xl font-bold underline">{{ strtoupper($captainName) }}</h3>
                    <p class="text-sm uppercase font-bold tracking-widest">{{ $captainPosition }}</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
