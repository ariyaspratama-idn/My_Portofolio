@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-black uppercase tracking-tighter text-orange-400">Inventory Keahlian</h2>
    <p class="text-slate-400">Pemetaan skill set lintas disiplin ilmu.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <!-- Form Tambah -->
    <div class="lg:col-span-1">
        <div class="glass p-6 rounded-2xl border border-slate-800 sticky top-6">
            <h3 class="text-lg font-bold mb-6 italic tracking-tight text-white">Entry Point &bull; Add Skill</h3>
            <form action="{{ route('admin.skills.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Nama Skill</label>
                    <input type="text" name="name" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-2 px-4 text-white focus:outline-none focus:border-orange-500 transition-all font-medium" placeholder="E.g. Laravel" required>
                </div>
                <div>
                    <label class="block text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Kategori</label>
                    <select name="category" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-2 px-4 text-white focus:outline-none focus:border-orange-500 transition-all font-medium" required>
                        <option value="Software">Software</option>
                        <option value="Mechanical">Mechanical</option>
                        <option value="Electronics">Electronics</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Proficiency (%)</label>
                    <input type="number" name="proficiency_level" min="1" max="100" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-2 px-4 text-white focus:outline-none focus:border-orange-500 transition-all font-medium" placeholder="1-100" required>
                </div>
                <button type="submit" class="w-full bg-orange-600 hover:bg-orange-500 text-white font-black py-3 rounded-lg transition-all uppercase tracking-widest text-xs shadow-lg shadow-orange-900/40">
                    Suntik Data
                </button>
            </form>
        </div>
    </div>

    <!-- Daftar Skill -->
    <div class="lg:col-span-2 space-y-6">
        @php $categories = ['Software', 'Mechanical', 'Electronics']; @endphp
        @foreach($categories as $cat)
        <div class="glass p-6 rounded-2xl border border-slate-800 shadow-2xl shadow-black/20">
            <h4 class="text-slate-400 font-black uppercase tracking-widest text-[10px] mb-6 border-b border-slate-800/50 pb-2 flex items-center">
                <span class="w-2 h-2 rounded-full mr-3 {{ $cat == 'Software' ? 'bg-emerald-500 shadow-[0_0_10px_#10b981]' : ($cat == 'Mechanical' ? 'bg-blue-500 shadow-[0_0_10px_#3b82f6]' : 'bg-yellow-500 shadow-[0_0_10px_#eab308]') }}"></span>
                {{ $cat }}
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($skills->where('category', $cat) as $skill)
                <div class="bg-slate-950/40 p-4 rounded-xl border border-slate-800/50 flex justify-between items-center group hover:border-slate-600 transition-all">
                    <div class="flex-1">
                        <div class="flex justify-between items-end mb-1">
                            <p class="font-bold text-slate-200 tracking-tight">{{ $skill->name }}</p>
                            <p class="text-[9px] text-slate-500 font-mono font-bold uppercase tracking-tighter">{{ $skill->proficiency_level }}%</p>
                        </div>
                        <div class="w-full bg-slate-900 rounded-full h-1">
                            <div class="h-1 rounded-full {{ $cat == 'Software' ? 'bg-emerald-500/50' : ($cat == 'Mechanical' ? 'bg-blue-500/50' : 'bg-yellow-500/50') }}" style="width: {{ $skill->proficiency_level }}%"></div>
                        </div>
                    </div>
                    <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" class="ml-4">
                        @csrf @method('DELETE')
                        <button class="text-slate-700 hover:text-red-400 opacity-0 group-hover:opacity-100 transition-all" onclick="return confirm('Hapus keahlian ini?')"><i class="fas fa-times-circle"></i></button>
                    </form>
                </div>
                @empty
                <div class="col-span-2 text-[10px] text-slate-600 uppercase font-bold tracking-tighter italic">N/A - Data Kosong</div>
                @endforelse
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
