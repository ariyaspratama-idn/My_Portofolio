@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-black uppercase tracking-tighter">Tambah Proyek</h2>
    <p class="text-slate-400">Inisialisasi record proyek baru ke dalam database.</p>
</div>

<div class="glass p-8 rounded-2xl border border-slate-800 max-w-4xl">
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-slate-400 text-sm font-bold mb-2 uppercase">Judul Proyek</label>
                <input type="text" name="title" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-orange-500 transition-all" placeholder="E.g. ERP Mechanical System" required>
            </div>
            <div>
                <label class="block text-slate-400 text-sm font-bold mb-2 uppercase">Kategori</label>
                <select name="category" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-orange-500 transition-all" required>
                    <option value="software">Software (Code)</option>
                    <option value="hardware">Hardware (Concrete)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-slate-400 text-sm font-bold mb-2 uppercase">Deskripsi Teknis</label>
            <textarea name="description" rows="4" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-orange-500 transition-all" placeholder="Jelaskan detail proyek..." required></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-slate-400 text-sm font-bold mb-2 uppercase">Tech Stack (Pisahkan dengan koma)</label>
                <input type="text" name="tech_stack" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-orange-500 transition-all" placeholder="Laravel, TiDB, Cloudinary, IoT" required>
            </div>
            <div>
                <label class="block text-slate-400 text-sm font-bold mb-2 uppercase">Banner Proyek (Gambar)</label>
                <input type="file" name="image" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-2 px-4 text-slate-400 focus:outline-none focus:border-orange-500 transition-all" required>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-slate-400 text-sm font-bold mb-2 uppercase">Live Link (Optional)</label>
                <input type="url" name="live_link" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-orange-500 transition-all" placeholder="https://...">
            </div>
            <div>
                <label class="block text-slate-400 text-sm font-bold mb-2 uppercase">GitHub Link (Optional)</label>
                <input type="url" name="github_link" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-orange-500 transition-all" placeholder="https://github.com/...">
            </div>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white px-10 py-4 rounded-lg font-black uppercase tracking-widest text-sm transition-all shadow-lg shadow-orange-900/20">
                Simpan Proyek
            </button>
        </div>
    </form>
</div>
@endsection
