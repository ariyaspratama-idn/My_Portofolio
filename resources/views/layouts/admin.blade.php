<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hybrid Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #0f172a; color: #f8fafc; }
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Desktop Sidebar -->
        <aside class="hidden md:flex flex-col w-64 glass shadow-xl">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-orange-500">HYBRID<span class="text-white">.OS</span></h1>
            </div>
            <nav class="flex-1 px-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-orange-500/20 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500/20' : '' }}">
                    <i class="fas fa-home mr-3"></i> Dashboard
                </a>
                <a href="{{ route('admin.projects.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-orange-500/20 transition-colors {{ request()->routeIs('admin.projects.*') ? 'bg-orange-500/20' : '' }}">
                    <i class="fas fa-code-branch mr-3 text-emerald-400"></i> Proyek
                </a>
                <a href="{{ route('admin.work-logs.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-orange-500/20 transition-colors {{ request()->routeIs('admin.work-logs.*') ? 'bg-orange-500/20' : '' }}">
                    <i class="fas fa-microblog mr-3 text-blue-400"></i> Log Kerja
                </a>
                <a href="{{ route('admin.skills.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-orange-500/20 transition-colors {{ request()->routeIs('admin.skills.*') ? 'bg-orange-500/20' : '' }}">
                    <i class="fas fa-tools mr-3 text-orange-400"></i> Keahlian
                </a>
                <a href="{{ route('admin.settings') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-orange-500/20 transition-colors {{ request()->routeIs('admin.settings') ? 'bg-orange-500/20' : '' }}">
                    <i class="fas fa-cog mr-3 text-slate-400"></i> Pengaturan
                </a>
            </nav>
            <div class="p-4">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="w-full text-left px-4 py-3 rounded-lg text-red-400 hover:bg-red-500/10 transition-colors">
                        <i class="fas fa-sign-out-alt mr-3"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-10 mb-20 md:mb-0">
            @if(session('success'))
                <div class="glass border-emerald-500/50 text-emerald-400 p-4 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="glass border-red-500/50 text-red-400 p-4 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
                </div>
            @endif
            
            @yield('content')
        </main>

        <!-- Mobile Navigation -->
        <nav class="md:hidden fixed bottom-0 left-0 right-0 glass shadow-2xl flex justify-around p-4 z-50">
            <a href="{{ route('admin.dashboard') }}" class="text-orange-500 text-xl"><i class="fas fa-home"></i></a>
            <a href="{{ route('admin.projects.index') }}" class="text-emerald-400 text-xl"><i class="fas fa-code-branch"></i></a>
            <a href="{{ route('admin.work-logs.index') }}" class="text-blue-400 text-xl"><i class="fas fa-plus-circle"></i></a>
            <a href="{{ route('admin.skills.index') }}" class="text-orange-400 text-xl"><i class="fas fa-tools"></i></a>
            <a href="{{ route('admin.settings') }}" class="text-slate-400 text-xl"><i class="fas fa-cog"></i></a>
        </nav>
    </div>
</body>
</html>
