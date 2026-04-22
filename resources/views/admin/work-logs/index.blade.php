@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-black uppercase tracking-tighter text-blue-400">Live Work Log</h2>
    <p class="text-slate-400">Update aktivitas harian Anda secara real-time.</p>
</div>

<div class="max-w-2xl mx-auto space-y-8">
    <!-- Post Form -->
    <div class="glass p-6 rounded-2xl border border-slate-800">
        <form action="{{ route('admin.work-logs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <textarea name="content" rows="3" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-3 px-4 text-white focus:outline-none focus:border-blue-500 transition-all resize-none" placeholder="Apa yang sedang Anda kerjakan hari ini?" required></textarea>
            </div>
            <div class="flex justify-between items-center">
                <div class="relative">
                    <input type="file" name="image" id="log-image" class="hidden" accept="image/*" capture="environment">
                    <label for="log-image" class="cursor-pointer bg-slate-800 hover:bg-slate-700 text-slate-300 px-4 py-2 rounded-lg text-sm transition-all flex items-center">
                        <i class="fas fa-camera mr-2"></i> Kamera / Galeri
                    </label>
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-2 rounded-lg font-bold transition-all shadow-lg shadow-blue-900/20">
                    Posting Log
                </button>
            </div>
        </form>
    </div>

    <!-- Feed -->
    <div class="space-y-6">
        @forelse($logs as $log)
        <div class="glass p-6 rounded-2xl border border-slate-800 relative group">
            <div class="flex justify-between items-start mb-4">
                <span class="text-[10px] uppercase font-black tracking-widest text-slate-500">{{ $log->created_at->locale('id')->diffForHumans() }}</span>
                <form action="{{ route('admin.work-logs.destroy', $log) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="text-slate-600 hover:text-red-400 transition-colors opacity-0 group-hover:opacity-100" onclick="return confirm('Hapus log ini?')"><i class="fas fa-trash text-xs"></i></button>
                </form>
            </div>
            <p class="text-slate-200 leading-relaxed font-medium">{{ $log->content }}</p>
            @if($log->image_url)
            <div class="mt-4 overflow-hidden rounded-xl border border-slate-700">
                <img src="{{ $log->image_url }}" class="w-full h-auto object-cover hover:scale-105 transition-transform duration-500">
            </div>
            @endif
        </div>
        @empty
        <div class="text-center py-20">
            <i class="fas fa-stream text-slate-800 text-6xl mb-4"></i>
            <p class="text-slate-500 italic">Belum ada aktivitas yang tercatat.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
