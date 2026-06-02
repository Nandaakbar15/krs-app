@extends('dashboard.layouts.main')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 anim-fade-up"
        style="animation-delay: 0.05s;">
        <div>
            <p class="text-xs font-semibold text-primary-500 uppercase tracking-widest mb-1.5">Dashboard</p>
            <h1 class="font-display text-3xl font-bold text-slate-900 tracking-tight">Selamat datang admin</h1>
            <p class="text-slate-400 text-sm mt-1">Ini adalah halaman admin</p>
        </div>
    </div>
@endsection
