@extends('layouts.main')
@section('title', 'Beranda')

@section('content')

    @php
        $previewProjects = [
            [
                'judul' => 'KopiKita — Coffee Shop',
                'deskripsi' => 'Website Coffee Shop dengan fokus pada branding dan UI/UX. Dibangun dengan HTML, CSS, JS untuk Frontend, dan Java & SQL untuk Backend.',
                'tag1' => 'Web Dev', 'tag2' => 'Java/SQL', 'ikon' => 'coffee', 'warna_bg' => 'from-amber-400 to-orange-600'
            ],
            [
                'judul' => 'Gradia — Academic Management',
                'deskripsi' => 'Website manajemen akademik mahasiswa. Meliputi perancangan UI/UX di Figma (Desktop & Mobile) hingga copywriting dan user flow.',
                'tag1' => 'UI/UX Design', 'tag2' => 'Figma', 'ikon' => 'layout', 'warna_bg' => 'from-blue-500 to-indigo-600'
            ],
            [
                'judul' => 'BrailleTek — IoT Tunanetra',
                'deskripsi' => 'Sistem IoT sederhana untuk membantu anak tunanetra. Menggunakan Arduino Uno untuk sensor dan Python untuk memproses data serial.',
                'tag1' => 'IoT', 'tag2' => 'Python', 'ikon' => 'cpu', 'warna_bg' => 'from-teal-400 to-emerald-600'
            ]
        ];
    @endphp

    <section id="home" class="min-h-screen flex items-center justify-center pt-20 pb-12 px-6 md:px-12 relative overflow-hidden">
        <div class="absolute top-20 -left-20 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
        <div class="absolute top-40 -right-20 w-96 h-96 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse" style="animation-delay: 2s;"></div>
        
        <div class="container mx-auto max-w-5xl flex flex-col-reverse md:flex-row items-center gap-12 relative z-10">
            <div class="flex-1 text-center md:text-left" data-aos="fade-right" data-aos-duration="1000">
                <span class="inline-block py-1.5 px-4 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold tracking-wider mb-6 border border-indigo-100 shadow-sm">
                    INFORMATICS ENGINEERING STUDENT
                </span>
                <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 mb-6 leading-tight">
                    Halo, Saya <br/>
                    <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        Annasya Maulafidatu Zahra
                    </span>
                </h1>
                <p class="text-lg text-slate-600 mb-8 max-w-2xl mx-auto md:mx-0 leading-relaxed">
                    Mahasiswa Teknik Informatika dengan IPK 3.85. Memiliki minat besar dalam Web Development, UI/UX Design, serta kecerdasan buatan (Machine Learning & Deep Learning).
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="{{ route('projects') }}" class="px-8 py-3.5 bg-indigo-600 text-white rounded-full font-medium hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-1 transition-all flex items-center justify-center gap-2">
                        Lihat Karya Saya <i data-lucide="briefcase" style="width: 18px; height: 18px;"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="px-8 py-3.5 bg-white text-slate-700 rounded-full font-medium border border-slate-200 hover:border-slate-300 hover:bg-slate-50 hover:shadow transition-all flex items-center justify-center gap-2">
                        Hubungi Saya <i data-lucide="mail" style="width: 18px; height: 18px;"></i>
                    </a>
                </div>
            </div>
            <div class="flex-1 flex justify-center md:justify-end" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                <div class="relative w-64 h-64 md:w-80 md:h-80 group">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-400 to-purple-400 rounded-full animate-pulse shadow-2xl group-hover:scale-105 transition-transform duration-500"></div>
                    <div class="absolute inset-2 bg-white rounded-full flex items-center justify-center overflow-hidden border-4 border-white relative z-10">
                        <img src="{{ asset('foto-annasya.jpeg') }}" alt="Foto Annasya" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white border-t border-slate-100">
        <div class="container mx-auto px-6 md:px-12 max-w-5xl text-center">
            <div data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">Sekilas Tentang Saya</h2>
                <p class="text-slate-600 leading-relaxed mb-8 max-w-3xl mx-auto text-lg">
                    Saya adalah mahasiswa Teknik Informatika di Telkom University Purwokerto. Selain fokus pada akademik, saya juga aktif di bidang desain, media sosial, dan penulisan copywriting. Saat ini saya mendalami ekosistem Laravel & React.
                </p>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-indigo-600 font-bold hover:text-indigo-800 transition-colors border-b-2 border-transparent hover:border-indigo-800 pb-1">
                    Kenali Saya Lebih Jauh <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50">
        <div class="container mx-auto px-6 md:px-12 max-w-5xl">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8 mb-12" data-aos="fade-up">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 mb-2">Jejak Langkah</h2>
                    <p class="text-slate-600">Pendidikan dan pengalaman profesional singkat saya.</p>
                </div>
                <a href="{{ route('resume') }}" class="px-6 py-3 bg-white text-slate-700 font-bold rounded-xl border border-slate-200 hover:border-indigo-300 hover:text-indigo-600 hover:shadow-sm transition-all flex items-center gap-2">
                    Lihat CV Lengkap <i data-lucide="file-text" style="width: 18px; height: 18px;"></i>
                </a>
            </div>

            <div class="grid md:grid-cols-2 gap-8" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 flex items-start gap-4 hover:shadow-md transition-shadow">
                    <div class="p-3 bg-indigo-100 rounded-xl text-indigo-600 shrink-0"><i data-lucide="graduation-cap"></i></div>
                    <div>
                        <h4 class="text-xl font-bold text-slate-800">S1 Teknik Informatika</h4>
                        <p class="text-indigo-600 font-medium mb-2">Telkom University Purwokerto</p>
                        <p class="text-sm text-slate-500">IPK: 3.85 / 4.00. Fokus pada rekayasa perangkat lunak dan arsitektur MVC.</p>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 flex items-start gap-4 hover:shadow-md transition-shadow">
                    <div class="p-3 bg-yellow-100 rounded-xl text-yellow-600 shrink-0"><i data-lucide="briefcase"></i></div>
                    <div>
                        <h4 class="text-xl font-bold text-slate-800">Content Creator</h4>
                        <p class="text-yellow-600 font-medium mb-2">Laoban Kopitiam Cirebon</p>
                        <p class="text-sm text-slate-500">Mengelola content plan, riset FYP, dan produksi 12 konten bulanan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 md:px-12 max-w-6xl">
            <div class="flex flex-col items-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4 text-center">Karya Pilihan</h2>
                <div class="w-20 h-1.5 bg-indigo-600 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mb-12 items-stretch">
                @foreach($previewProjects as $index => $project)
                <div class="bg-slate-50 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group border border-slate-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="h-48 bg-gradient-to-br {{ $project['warna_bg'] }} relative flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $project['ikon'] }}" class="text-white opacity-50 group-hover:scale-110 transition-transform duration-500" style="width: 56px; height: 56px;"></i>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex gap-2 mb-3">
                                <span class="text-xs font-bold px-2 py-1 bg-indigo-100 text-indigo-700 rounded">{{ $project['tag1'] }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-800 mb-2 line-clamp-2">{{ $project['judul'] }}</h3>
                            <p class="text-slate-600 mb-4 text-sm leading-relaxed line-clamp-3">
                                {{ $project['deskripsi'] }}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center" data-aos="zoom-in">
                <a href="{{ route('projects') }}" class="inline-flex px-8 py-4 bg-slate-900 text-white font-bold rounded-full shadow-lg hover:bg-indigo-600 hover:-translate-y-1 transition-all gap-2">
                    Jelajahi Semua Proyek & Repositori <i data-lucide="arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

@endsection