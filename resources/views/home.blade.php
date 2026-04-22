@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="min-h-screen flex items-center justify-center pt-20 px-6">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div data-aos="fade-right">
            <h1 class="text-6xl md:text-8xl font-black leading-none tracking-tighter mb-6">
                THE <span class="text-gradient">HYBRID</span><br>ENGINEER
            </h1>
            <p class="text-xl md:text-2xl text-slate-400 font-light max-w-xl mb-10 leading-relaxed">
                Bridging <span class="text-white font-bold">Code</span> and <span class="text-white font-bold">Concrete</span>. Spesialis Laravel, Sistem Server Hardware, & Mechanical Engineering.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#projects" class="bg-orange-600 text-white px-10 py-5 rounded-2xl font-black uppercase tracking-widest text-xs shadow-2xl shadow-orange-900/40 hover:scale-105 transition-all">Lihat Karya</a>
                <a href="#hybrid" class="glass text-white px-10 py-5 rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-slate-800 transition-all">Hybrid Section</a>
            </div>
        </div>
        <div class="relative" data-aos="zoom-in" data-aos-delay="200">
            <div class="absolute -inset-4 bg-orange-500/20 rounded-[4rem] blur-3xl"></div>
            <div class="relative glass p-4 rounded-[4rem] border-slate-700/50 shadow-2xl overflow-hidden aspect-square flex items-center justify-center group">
                <div class="text-center">
                    <i class="fas fa-microchip text-8xl text-orange-500 mb-6 group-hover:scale-110 transition-transform"></i>
                    <p class="font-black text-2xl uppercase tracking-widest">Logic & Gear</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="py-32 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-end mb-16" data-aos="fade-up">
            <div>
                <h2 class="text-4xl font-black uppercase tracking-tighter mb-2 italic">Featured <span class="text-orange-500">Projects</span></h2>
                <p class="text-slate-500 font-bold uppercase tracking-widest text-[10px]">Pekerjaan Terpilih & Riset Terapan</p>
            </div>
            <div class="hidden md:block text-slate-800 font-black text-6xl tracking-tighter opacity-50 uppercase">Showcase</div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            @forelse($projects as $index => $project)
            <div class="card-hybrid glass rounded-[2.5rem] overflow-hidden group border-slate-800/50" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="relative h-80 overflow-hidden">
                    <img src="{{ $project->image_url }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-60"></div>
                    <div class="absolute top-6 left-6 flex gap-2">
                        @foreach($project->tech_stack as $tech)
                        <span class="bg-black/40 backdrop-blur-md px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border border-white/10 text-white">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="p-10">
                    <span class="text-orange-500 font-black uppercase tracking-widest text-[10px] mb-2 block">{{ $project->category }}</span>
                    <h3 class="text-2xl font-black mb-4 tracking-tight group-hover:text-orange-500 transition-colors uppercase">{{ $project->title }}</h3>
                    <p class="text-slate-400 text-sm mb-8 leading-relaxed line-clamp-3">{{ $project->description }}</p>
                    <div class="flex justify-between items-center">
                        <div class="flex gap-4">
                            @if($project->github_link)
                            <a href="{{ $project->github_link }}" class="text-slate-400 hover:text-white text-xl"><i class="fab fa-github"></i></a>
                            @endif
                            @if($project->live_link)
                            <a href="{{ $project->live_link }}" class="text-slate-400 hover:text-white text-xl"><i class="fas fa-external-link-alt text-lg"></i></a>
                            @endif
                        </div>
                        <a href="#" class="text-xs font-black uppercase tracking-widest text-orange-500 flex items-center group/btn">
                            See Technical Details <i class="fas fa-arrow-right ml-2 group-hover/btn:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-2 py-20 text-center glass rounded-3xl border-dashed border-slate-800">
                <p class="text-slate-600 font-bold uppercase tracking-widest">Database Proyek Kosong</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Hybrid Section -->
<section id="hybrid" class="py-32 bg-slate-950/50 border-y border-slate-900 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div data-aos="fade-right">
                <h2 class="text-5xl font-black uppercase tracking-tighter mb-8 leading-none">
                    Dua Dunia, <br><span class="text-blue-500 italic">Satu Visi.</span>
                </h2>
                <p class="text-lg text-slate-400 mb-10 leading-relaxed font-light">
                    Sebagai <span class="bg-blue-500/10 text-blue-400 px-1 font-bold">Head Mechanic</span> dan <span class="bg-emerald-500/10 text-emerald-400 px-1 font-bold">Fullstack Developer</span>, saya tidak hanya membangun abstraksi kode, tapi juga memahami limitasi dan potensi mesin industri secara fisik.
                </p>
                
                <div class="space-y-8">
                    @foreach(['Software' => 'Code, Architecture & Security', 'Mechanical' => 'Internal Combustion & Power Transmission', 'Electronics' => 'Sensors, Controllers & IoT'] as $label => $desc)
                    <div class="flex items-start gap-6 group">
                        <div class="w-12 h-12 rounded-2xl glass flex items-center justify-center shrink-0 group-hover:bg-orange-600 group-hover:scale-110 transition-all duration-500">
                            <i class="fas {{ $label == 'Software' ? 'fa-code' : ($label == 'Mechanical' ? 'fa-cog' : 'fa-bolt') }} text-orange-500 group-hover:text-white transition-colors"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-xs uppercase tracking-[0.2em] mb-1 text-white">{{ $label }}</h4>
                            <p class="text-sm text-slate-500 font-medium">{{ $desc }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-6" data-aos="fade-left">
                <div class="space-y-6 pt-12">
                    <div class="glass p-2 rounded-3xl aspect-[3/4] overflow-hidden">
                        <div class="w-full h-full rounded-2xl bg-slate-800 flex items-center justify-center">
                           <i class="fas fa-wrench text-6xl text-slate-700"></i>
                        </div>
                    </div>
                    <div class="glass p-2 rounded-3xl aspect-square overflow-hidden bg-orange-600 flex items-center justify-center">
                        <i class="fas fa-terminal text-4xl text-white"></i>
                    </div>
                </div>
                <div class="space-y-6">
                    <div class="glass p-2 rounded-3xl aspect-square overflow-hidden bg-blue-600 flex items-center justify-center">
                        <i class="fas fa-tools text-4xl text-white"></i>
                    </div>
                    <div class="glass p-2 rounded-3xl aspect-[3/4] overflow-hidden">
                        <div class="w-full h-full rounded-2xl bg-slate-800 flex items-center justify-center">
                            <i class="fas fa-microchip text-6xl text-slate-700"></i>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Work Log Feed -->
<section id="logs" class="py-32 px-6">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-20" data-aos="fade-up">
            <h2 class="text-4xl font-black uppercase tracking-tighter italic mb-4">LIVE <span class="text-blue-500">WORK LOG</span></h2>
            <p class="text-slate-500 font-black uppercase tracking-widest text-[10px]">Aktivitas Real-time di Laboratorium & Bengkel</p>
        </div>

        <div class="space-y-12">
            @forelse($workLogs as $index => $log)
            <div class="relative flex gap-8 md:gap-12 pl-4" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="absolute left-0 top-0 bottom-0 w-px bg-slate-800"></div>
                <div class="absolute left-[-4px] top-4 w-2 h-2 rounded-full bg-blue-500 shadow-[0_0_10px_#3b82f6]"></div>
                
                <div class="flex-1 pb-12">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-[10px] uppercase font-black tracking-widest text-slate-500 bg-slate-900 px-3 py-1 rounded-full border border-slate-800">{{ $log->created_at->locale('id')->diffForHumans() }}</span>
                    </div>
                    <div class="glass p-10 rounded-[2.5rem] border-slate-800/40 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-8 opacity-10">
                            <i class="fas fa-quote-right text-4xl text-blue-500"></i>
                        </div>
                        <p class="text-lg md:text-xl text-slate-200 font-medium leading-relaxed italic">"{{ $log->content }}"</p>
                        @if($log->image_url)
                        <div class="mt-8 rounded-3xl overflow-hidden border border-slate-800">
                            <img src="{{ $log->image_url }}" class="w-full h-auto object-cover opacity-80 hover:opacity-100 transition-opacity">
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-20 text-slate-600 font-bold uppercase tracking-widest">Log Aktivitas Masih Kosong</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
