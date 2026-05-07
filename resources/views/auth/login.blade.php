<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Barangay New Era</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Outfit', sans-serif; }</style>
</head>
<body class="bg-blue-800 flex items-center justify-center min-h-screen">
    <div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-md">
        <div class="text-center mb-10">
            <img src="{{ asset('logo.png') }}" class="h-20 mx-auto mb-4" alt="Logo">
            <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Barangay New Era</h1>
            <p class="text-slate-400 text-sm font-bold">Management System Access</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="space-y-6">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">Email Address</label>
                    <input type="email" name="email" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">Password</label>
                    <input type="password" name="password" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <button type="submit" class="w-full bg-blue-700 text-white font-bold py-4 rounded-2xl hover:bg-blue-900 transition-all shadow-lg">Login to System</button>
            </div>
            @if($errors->any())
                <p class="mt-4 text-center text-red-500 text-xs font-bold">{{ $errors->first() }}</p>
            @endif
        </form>
    </div>
</body>
</html>
