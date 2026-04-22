<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hybrid Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #020617; color: #f8fafc; }
        .grid-bg {
            background-image: linear-gradient(to right, #1e293b 1px, transparent 1px),
                              linear-gradient(to bottom, #1e293b 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>
</head>
<body class="grid-bg flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md bg-slate-900/80 backdrop-blur-xl p-8 rounded-2xl border border-slate-800 shadow-2xl">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-black text-orange-500 tracking-tighter">HYBRID<span class="text-white">.OS</span></h1>
            <p class="text-slate-400 mt-2 font-medium uppercase tracking-widest text-xs">Akses Sistem Kontrol</p>
        </div>

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-slate-400 text-sm font-bold mb-2 uppercase tracking-tight">Kunci Admin</label>
                <input type="password" name="admin_key" 
                    class="w-full bg-slate-950 border border-slate-800 rounded-lg py-4 px-4 text-white focus:outline-none focus:border-orange-500 transition-all font-mono"
                    placeholder="Masukkan token rahasia..." required autofocus>
            </div>

            @if(session('error'))
                <p class="text-red-500 text-sm text-center font-medium">{{ session('error') }}</p>
            @endif

            <button type="submit" 
                class="w-full bg-orange-600 hover:bg-orange-500 text-white font-black py-4 rounded-lg transition-all shadow-lg shadow-orange-900/20 uppercase tracking-widest text-sm">
                Inisialisasi Sesi
            </button>
        </form>

        <p class="mt-8 text-center text-slate-600 text-[10px] uppercase font-bold tracking-widest">
            Hardware secured &bull; Encrypted Connection
        </p>
    </div>
</body>
</html>
