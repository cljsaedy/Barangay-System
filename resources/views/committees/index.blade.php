@extends('layouts.app')

@section('content')
<div class="mb-10">
    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Committee Management</h1>
    <p class="text-slate-500 mt-1">Select a committee to manage activities, accomplishments, and records.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    @foreach($committees as $committee)
    <a href="{{ route('committees.show', $committee->id) }}" class="group bg-white p-8 rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl hover:border-blue-300 transition-all">
        <div class="bg-{{ $committee->color }}-50 text-{{ $committee->color }}-600 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <i class="fa-solid {{ $committee->icon }} text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-slate-800 mb-2">{{ $committee->name }}</h3>
        <p class="text-slate-500 text-sm leading-relaxed mb-4">{{ $committee->description }}</p>
        <div class="flex items-center text-xs font-bold text-slate-400 uppercase tracking-widest">
            <i class="fa-solid fa-user-tie mr-2"></i>
            {{ $committee->chairperson ? $committee->chairperson->full_name : 'No Chair Assigned' }}
        </div>
    </a>
    @endforeach
</div>
@endsection
