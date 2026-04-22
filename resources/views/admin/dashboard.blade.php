@extends('layouts.admin')

@section('content')
<div class="mb-10">
    <h2 class="text-3xl font-black uppercase tracking-tighter">Dashboard</h2>
    <p class="text-slate-400">Ringkasan operasional sistem hibrida.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="glass p-6 rounded-2xl border-l-4 border-emerald-500">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-slate-400 font-bold uppercase text-xs tracking-widest">Total Proyek</h3>
            <i class="fas fa-code-branch text-emerald-500 text-xl"></i>
        </div>
        <p class="text-4xl font-black">{{ $stats['projects'] }}</p>
    </div>

    <div class="glass p-6 rounded-2xl border-l-4 border-blue-500">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-slate-400 font-bold uppercase text-xs tracking-widest">Log Aktivitas</h3>
            <i class="fas fa-microblog text-blue-500 text-xl"></i>
        </div>
        <p class="text-4xl font-black">{{ $stats['work_logs'] }}</p>
    </div>

    <div class="glass p-6 rounded-2xl border-l-4 border-orange-500">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-slate-400 font-bold uppercase text-xs tracking-widest">Keahlian Terdata</h3>
            <i class="fas fa-tools text-orange-500 text-xl"></i>
        </div>
        <p class="text-4xl font-black">{{ $stats['skills'] }}</p>
    </div>
</div>

<div class="mt-10 grid grid-cols-1 lg:grid-cols-2 gap-10">
    <div class="glass p-8 rounded-2xl">
        <h3 class="text-xl font-bold mb-6 flex items-center">
            <i class="fas fa-bolt mr-3 text-yellow-400"></i> Kontrol Cepat
        </h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('admin.projects.create') }}" class="bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-400 p-4 rounded-xl text-center border border-emerald-500/30 transition-all">
                <i class="fas fa-plus mb-2 block"></i> Proyek Baru
            </a>
            <a href="{{ route('admin.work-logs.index') }}" class="bg-blue-600/20 hover:bg-blue-600/30 text-blue-400 p-4 rounded-xl text-center border border-blue-500/30 transition-all">
                <i class="fas fa-edit mb-2 block"></i> Update Log
            </a>
        </div>
    </div>

    <div class="glass p-8 rounded-2xl">
        <h3 class="text-xl font-bold mb-6 flex items-center">
            <i class="fas fa-info-circle mr-3 text-slate-400"></i> Status Infrastruktur
        </h3>
        <div class="space-y-4">
            <div class="flex justify-between items-center text-sm">
                <span class="text-slate-400 uppercase tracking-widest text-[10px] font-bold">Database</span>
                <span class="text-emerald-400 font-bold">Terhubung (TiDB)</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-slate-400 uppercase tracking-widest text-[10px] font-bold">Storage</span>
                <span class="text-emerald-400 font-bold">Aktif (Cloudinary)</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-slate-400 uppercase tracking-widest text-[10px] font-bold">Deployment</span>
                <span class="text-orange-400 font-bold">Optimized for Vercel</span>
            </div>
        </div>
    </div>
</div>
@endsection
