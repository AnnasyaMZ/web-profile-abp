@extends('layouts.main')
@section('title', 'Proyek & Repositori')
@section('content')
<section class="py-24 bg-slate-50 min-h-screen">
    <div class="container mx-auto px-6 max-w-7xl">
        <div class="flex flex-col items-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl font-bold text-slate-900 mb-4 text-center">Proyek & Repositori</h2>
            <div class="w-24 h-1.5 bg-indigo-600 rounded-full"></div>
            <p class="text-slate-600 mt-6 text-center max-w-2xl text-lg">
                Beberapa hasil karya, kolaborasi, dan repositori GitHub yang pernah saya kerjakan selama perkuliahan.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($projects as $index => $project)
            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group border border-slate-100 flex flex-col" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                <div class="h-48 bg-gradient-to-br {{ $project['warna_bg'] }} relative overflow-hidden flex items-center justify-center">
                    <i data-lucide="{{ $project['ikon'] }}" class="text-white opacity-40 group-hover:scale-110 group-hover:opacity-60 transition-all duration-500" style="width: 80px; height: 80px;"></i>
                    <div class="absolute inset-0 bg-slate-900 opacity-0 group-hover:opacity-10 transition-opacity"></div>
                </div>
                
                <div class="p-8 flex-1 flex flex-col relative">
                    <div class="flex gap-2 mb-4">
                        <span class="text-xs font-bold px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full border border-indigo-100">{{ $project['tag1'] }}</span>
                        <span class="text-xs font-bold px-3 py-1 bg-slate-50 text-slate-600 rounded-full border border-slate-200">{{ $project['tag2'] }}</span>
                    </div>
                    
                    <h3 class="text-xl font-bold text-slate-800 mb-3">{{ $project['judul'] }}</h3>
                    <p class="text-slate-600 mb-6 text-sm flex-1 leading-relaxed text-justify">
                        {{ $project['deskripsi'] }}
                    </p>
                    
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        @if($project['repo'])
                            <a href="https://github.com/{{ $project['repo'] }}" target="_blank" class="inline-flex items-center gap-2 text-sm font-bold text-slate-700 hover:text-indigo-600 transition-colors bg-slate-50 hover:bg-indigo-50 px-4 py-2 rounded-lg border border-slate-200 hover:border-indigo-200">
                                <i data-lucide="github" style="width: 18px; height: 18px;"></i>
                                {{ explode('/', $project['repo'])[1] }} </a>
                        @else
                            <a href="#" class="inline-flex items-center gap-2 text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors">
                                Lihat Detail <i data-lucide="external-link" style="width: 16px; height: 16px;"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection