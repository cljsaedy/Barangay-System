<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay New Era - Management System</title>

    <!-- Google Sans Equivalent (Outfit) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome 6.5.1 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Datatables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Moment.js (Moved here to fix ReferenceErrors) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
        }

        .bg-watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            height: 600px;
            background-image: url("{{ asset('logo.png') }}");
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            opacity: 0.03;
            z-index: -1;
            pointer-events: none;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #1e40af !important;
            color: white !important;
            border: none !important;
            border-radius: 8px;
        }
        table.dataTable border-bottom { border: none !important; }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 6px 12px;
            margin-bottom: 10px;
            outline: none;
        }

        .select2-container--default .select2-selection--single {
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            height: 42px;
            padding-top: 5px;
        }

        @media print {
            .no-print { display: none !important; }
            .bg-watermark { display: none !important; }
            body { background-color: white !important; }
            main { padding-top: 0 !important; }
        }
    </style>
</head>
<body class="text-slate-900">

    <div class="bg-watermark"></div>

    <nav class="bg-blue-800 shadow-md fixed w-full z-50 top-0 no-print">
        <div class="px-4 py-3 lg:px-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center justify-start">
                    <div class="relative inline-block text-left">
                        <button id="menu-button" class="flex items-center justify-center p-2 text-white rounded-lg hover:bg-blue-700 focus:outline-none transition-colors">
                            <i class="fa-solid fa-bars-staggered text-xl"></i>
                            <span class="ml-2 font-semibold hidden md:block uppercase tracking-wider text-sm">Menu</span>
                        </button>
                        <div id="nav-dropdown" class="hidden absolute left-0 mt-3 w-72 origin-top-left bg-white border border-slate-200 rounded-xl shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none overflow-hidden">
                            <div class="py-2 px-2 max-h-[85vh] overflow-y-auto">
                                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm {{ Request::is('/') ? 'text-blue-700 font-bold bg-blue-50' : 'text-slate-600 font-medium' }} rounded-lg hover:bg-blue-50">
                                    <i class="fa-solid fa-chart-line w-6"></i> Dashboard
                                </a>
                                <a href="{{ route('residents.index') }}" class="flex items-center px-4 py-3 text-sm {{ Request::is('residents*') ? 'text-blue-700 font-bold bg-blue-50' : 'text-slate-600 font-medium' }} rounded-lg hover:bg-blue-50">
                                    <i class="fa-solid fa-users w-6"></i> Resident Management
                                </a>
                                @if(auth()->user()->role !== 'Committee')
                                <a href="{{ route('documents.index') }}" class="flex items-center px-4 py-3 text-sm {{ Request::is('documents*') ? 'text-blue-700 font-bold bg-blue-50' : 'text-slate-600 font-medium' }} rounded-lg hover:bg-blue-50">
                                    <i class="fa-solid fa-file-invoice w-6"></i> Barangay Document Issuance
                                </a>
                                @endif
                                <a href="{{ route('blotters.index') }}" class="flex items-center px-4 py-3 text-sm {{ Request::is('blotters*') ? 'text-blue-700 font-bold bg-blue-50' : 'text-slate-600 font-medium' }} rounded-lg hover:bg-blue-50">
                                    <i class="fa-solid fa-scale-balanced w-6"></i> Blotter Management
                                </a>
                                <a href="{{ route('households.index') }}" class="flex items-center px-4 py-3 text-sm {{ Request::is('households*') ? 'text-blue-700 font-bold bg-blue-50' : 'text-slate-600 font-medium' }} rounded-lg hover:bg-blue-50">
                                    <i class="fa-solid fa-house-chimney w-6"></i> Household & Purok Management
                                </a>
                                @if(auth()->user()->role !== 'Committee')
                                <a href="{{ route('permits.index') }}" class="flex items-center px-4 py-3 text-sm {{ Request::is('permits*') ? 'text-blue-700 font-bold bg-blue-50' : 'text-slate-600 font-medium' }} rounded-lg hover:bg-blue-50">
                                    <i class="fa-solid fa-store w-6"></i> Business Permit Management
                                </a>
                                @endif
                                <a href="{{ route('officials.index') }}" class="flex items-center px-4 py-3 text-sm {{ Request::is('officials*') ? 'text-blue-700 font-bold bg-blue-50' : 'text-slate-600 font-medium' }} rounded-lg hover:bg-blue-50">
                                    <i class="fa-solid fa-user-tie w-6"></i> Barangay Officials & Staff
                                </a>
                                <a href="{{ route('committees.index') }}" class="flex items-center px-4 py-3 text-sm {{ Request::is('committees*') ? 'text-blue-700 font-bold bg-blue-50' : 'text-slate-600 font-medium' }} rounded-lg hover:bg-blue-50">
                                    <i class="fa-solid fa-users-rectangle w-6"></i> Committee Management
                                </a>
                                <a href="{{ route('reports.index') }}" class="flex items-center px-4 py-3 text-sm {{ Request::is('reports*') ? 'text-blue-700 font-bold bg-blue-50' : 'text-slate-600 font-medium' }} rounded-lg hover:bg-blue-50">
                                    <i class="fa-solid fa-chart-pie w-6"></i> Reports & Analytics
                                </a>
                                @if(auth()->user()->role == 'Admin')
                                <hr class="my-2 border-slate-100">
                                <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 text-sm {{ Request::is('users*') ? 'text-blue-700 font-bold bg-blue-50' : 'text-slate-600 font-medium' }} rounded-lg hover:bg-blue-50">
                                    <i class="fa-solid fa-user-shield w-6"></i> User Management
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col items-center">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="h-12 w-auto">
                    <span class="text-[10px] font-bold text-white uppercase tracking-widest mt-1">Barangay New Era</span>
                </div>

                <div class="flex items-center">
                    <div class="relative ml-3">
                        <button id="user-button" class="flex items-center space-x-3 focus:outline-none group">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-semibold text-white group-hover:text-blue-200 leading-none">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] text-blue-200 leading-none mt-1 uppercase font-bold tracking-tighter">{{ auth()->user()->role }}</p>
                            </div>
                            <div class="h-10 w-10 rounded-full bg-white flex items-center justify-center text-blue-800 font-bold border-2 border-blue-400 shadow-sm">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        </button>
                        <div id="user-dropdown" class="hidden absolute right-0 mt-3 w-48 origin-top-right bg-white border border-slate-200 rounded-xl shadow-2xl ring-1 ring-black ring-opacity-5">
                            <div class="py-1">
                                <a href="{{ route('logout') }}" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-bold">
                                    <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-32 pb-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative z-10">
        @yield('content')
    </main>

    <script>
        document.getElementById('menu-button').onclick = function(e) { e.stopPropagation(); document.getElementById('nav-dropdown').classList.toggle('hidden'); document.getElementById('user-dropdown').classList.add('hidden'); }
        document.getElementById('user-button').onclick = function(e) { e.stopPropagation(); document.getElementById('user-dropdown').classList.toggle('hidden'); document.getElementById('nav-dropdown').classList.add('hidden'); }
        window.onclick = function() { document.getElementById('nav-dropdown').classList.add('hidden'); document.getElementById('user-dropdown').classList.add('hidden'); }
    </script>

    @stack('scripts')
</body>
</html>
