@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-black uppercase tracking-tighter">Manajemen Proyek</h2>
    <a href="{{ route('admin.projects.create') }}" class="bg-orange-600 hover:bg-orange-500 text-white px-6 py-3 rounded-lg font-bold transition-all shadow-lg shadow-orange-900/20">
        <i class="fas fa-plus mr-2"></i> Tambah Proyek
    </a>
</div>

<div class="glass overflow-hidden rounded-2xl border border-slate-800">
    <table class="w-full text-left">
        <thead class="bg-slate-950 text-slate-400 text-xs uppercase tracking-widest font-bold">
            <tr>
                <th class="px-6 py-4">Proyek</th>
                <th class="px-6 py-4">Kategori</th>
                <th class="px-6 py-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse($projects as $project)
            <tr class="hover:bg-slate-800/50 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        @if($project->image_url)
                        <img src="{{ $project->image_url }}" class="w-12 h-12 rounded-lg object-cover mr-4 border border-slate-700">
                        @else
                        <div class="w-12 h-12 rounded-lg bg-slate-800 mr-4 flex items-center justify-center border border-slate-700">
                            <i class="fas fa-image text-slate-600"></i>
                        </div>
                        @endif
                        <div>
                            <p class="font-bold text-white">{{ $project->title }}</p>
                            <p class="text-xs text-slate-500">{{ Str::limit($project->description, 50) }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $project->category == 'software' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-orange-500/20 text-orange-400' }}">
                        {{ $project->category }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('admin.projects.edit', $project) }}" class="text-blue-400 hover:text-blue-300 p-2"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus proyek ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-300 p-2"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="px-6 py-10 text-center text-slate-500 italic">Belum ada proyek terdata.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
