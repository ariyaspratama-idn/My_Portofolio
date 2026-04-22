@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-black uppercase tracking-tighter text-slate-100">Koneksi & Identitas</h2>
    <p class="text-slate-400">Parameter komunikasi sistem hibrida.</p>
</div>

<div class="max-w-4xl glass p-8 rounded-2xl border border-slate-800">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Kontak Langsung -->
            <div class="space-y-4">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-orange-500 mb-6 flex items-center">
                    <i class="fas fa-satellite-dish mr-2"></i> Jalur Komunikasi
                </h3>
                <div>
                    <label class="block text-slate-500 text-[10px] font-bold uppercase mb-1">WhatsApp (Format: 628...)</label>
                    <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-orange-500 transition-all font-mono" placeholder="628123456789">
                </div>
                <div>
                    <label class="block text-slate-500 text-[10px] font-bold uppercase mb-1">Telepon</label>
                    <input type="text" name="phone_number" value="{{ $settings['phone_number'] ?? '' }}" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-orange-500 transition-all font-mono" placeholder="08123456789">
                </div>
                <div>
                    <label class="block text-slate-500 text-[10px] font-bold uppercase mb-1">Email (Gmail)</label>
                    <input type="email" name="email_address" value="{{ $settings['email_address'] ?? '' }}" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-orange-500 transition-all font-mono" placeholder="email@gmail.com">
                </div>
            </div>

            <!-- Media Sosial -->
            <div class="space-y-4">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-blue-500 mb-6 flex items-center">
                    <i class="fas fa-share-alt mr-2"></i> Arsip Sosial
                </h3>
                <div>
                    <label class="block text-slate-500 text-[10px] font-bold uppercase mb-1">Instagram (@username)</label>
                    <input type="text" name="instagram_username" value="{{ $settings['instagram_username'] ?? '' }}" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-blue-500 transition-all font-mono" placeholder="username">
                </div>
                <div>
                    <label class="block text-slate-500 text-[10px] font-bold uppercase mb-1">TikTok (@username)</label>
                    <input type="text" name="tiktok_username" value="{{ $settings['tiktok_username'] ?? '' }}" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-blue-500 transition-all font-mono" placeholder="username">
                </div>
                <div>
                    <label class="block text-slate-500 text-[10px] font-bold uppercase mb-1">Facebook (Username/ID)</label>
                    <input type="text" name="facebook_id" value="{{ $settings['facebook_id'] ?? '' }}" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-blue-500 transition-all font-mono" placeholder="username.id">
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-slate-800/50 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-[9px] text-slate-600 font-bold uppercase tracking-widest italic text-center md:text-left">Semua link akan di-generate otomatis menjadi deep-link di mobile.</p>
            <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-500 text-white font-black px-10 py-4 rounded-lg transition-all uppercase tracking-widest text-xs shadow-lg shadow-blue-900/40">
                Sinkronisasi Identitas
            </button>
        </div>
    </form>
</div>
@endsection
