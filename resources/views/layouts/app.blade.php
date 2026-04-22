<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Hybrid Engineer | Bridging Code and Concrete</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800;900&display=swap');
        html { scroll-behavior: smooth; }
        body { background-color: #020617; color: #f8fafc; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .grid-bg {
            background-image: linear-gradient(to right, #1e293b 1px, transparent 1px),
                              linear-gradient(to bottom, #1e293b 1px, transparent 1px);
            background-size: 80px 80px;
        }
        .text-gradient { background: linear-gradient(45deg, #f97316, #fbbf24); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .glass { background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .card-hybrid { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hybrid:hover { transform: translateY(-10px); }
    </style>
</head>
<body class="grid-bg">
    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-black tracking-tighter">HYBRID<span class="text-orange-500">.</span></h1>
            <div class="hidden md:flex space-x-8 text-[10px] font-black uppercase tracking-widest text-slate-400">
                <a href="#projects" class="hover:text-white transition-colors">Projects</a>
                <a href="#hybrid" class="hover:text-white transition-colors">Hybrid</a>
                <a href="#logs" class="hover:text-white transition-colors">Work Log</a>
                <a href="#contact" class="hover:text-white transition-colors">Contact</a>
            </div>
            <a href="#contact" class="bg-orange-600 text-white px-6 py-2 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg shadow-orange-900/40 hover:scale-105 transition-all">HUBUNGI SAYA</a>
        </div>
    </nav>

    @yield('content')

    <!-- Footer -->
    <footer id="contact" class="bg-slate-950 mt-20 py-20 border-t border-slate-900">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div data-aos="fade-up">
                <h2 class="text-4xl font-black mb-4 italic tracking-tighter">The Hybrid <span class="text-orange-500 text-gradient">Engineer</span></h2>
                <p class="text-slate-400 max-w-lg mx-auto text-sm mb-12">Menjembatani dunia kode digital dan infrastruktur fisik. Siap berkolaborasi untuk solusi industri masa depan.</p>
            </div>
            
            <div class="flex justify-center flex-wrap gap-4 mb-16" data-aos="fade-up" data-aos-delay="200">
                @if(isset($settings['whatsapp_number']))
                    <a href="https://wa.me/{{ $settings['whatsapp_number'] }}" class="bg-slate-900 p-4 rounded-2xl text-emerald-400 text-2xl hover:bg-emerald-500 hover:text-white transition-all shadow-xl"><i class="fab fa-whatsapp"></i></a>
                @endif
                @if(isset($settings['email_address']))
                    <a href="mailto:{{ $settings['email_address'] }}" class="bg-slate-900 p-4 rounded-2xl text-blue-400 text-2xl hover:bg-blue-500 hover:text-white transition-all shadow-xl"><i class="fas fa-envelope"></i></a>
                @endif
                @if(isset($settings['instagram_username']))
                    <a href="https://instagram.com/{{ $settings['instagram_username'] }}" class="bg-slate-900 p-4 rounded-2xl text-pink-400 text-2xl hover:bg-pink-500 hover:text-white transition-all shadow-xl"><i class="fab fa-instagram"></i></a>
                @endif
                @if(isset($settings['tiktok_username']))
                    <a href="https://tiktok.com/@{{ $settings['tiktok_username'] }}" class="bg-slate-900 p-4 rounded-2xl text-white text-2xl hover:bg-slate-800 hover:scale-110 transition-all shadow-xl"><i class="fab fa-tiktok"></i></a>
                @endif
                @if(isset($settings['facebook_id']))
                    <a href="https://facebook.com/{{ $settings['facebook_id'] }}" class="bg-slate-900 p-4 rounded-2xl text-blue-600 text-2xl hover:bg-blue-600 hover:text-white transition-all shadow-xl"><i class="fab fa-facebook"></i></a>
                @endif
            </div>

            <p class="text-slate-600 text-[10px] font-black uppercase tracking-[0.3em]">© {{ date('Y') }} Optimized for Industrial Performance • Powered by Laravel 11</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>
