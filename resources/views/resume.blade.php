@extends('layouts.main')
@section('title', 'Resume Lengkap')
@section('content')
<section class="py-20 bg-slate-50">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-1 space-y-8" data-aos="fade-right">
                <div class="bg-white p-8 rounded-3xl shadow-sm border">
                    <h3 class="text-xl font-bold mb-6 flex items-center gap-2 text-indigo-600">
                        <i data-lucide="award"></i> Keahlian Teknis
                    </h3>
                    <div class="space-y-4">
                        @php
                            $skillLevels = [
                                'UI/UX Design (Figma)' => '90%',
                                'Web Dev (Laravel/React)' => '85%',
                                'Machine/Deep Learning' => '75%',
                                'IoT (Arduino/Python)' => '80%'
                            ];
                        @endphp
                        @foreach($skillLevels as $name => $level)
                        <div>
                            <div class="flex justify-between text-sm font-semibold mb-1">
                                <span>{{ $name }}</span>
                                <span>{{ $level }}</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-indigo-600 h-full transition-all duration-1000" style="width: {{ $level }}"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-yellow-100">
                    <h3 class="text-xl font-bold mb-4 flex items-center gap-2 text-yellow-600">
                        <i data-lucide="medal"></i> Prestasi Utama
                    </h3>
                    <ul class="text-sm text-slate-600 space-y-4">
                        <li class="flex gap-3">
                            <i data-lucide="check-circle" class="text-emerald-500 shrink-0"></i>
                            <span>100 Besar Duta Bahasa Inggris Nasional (Prestasi Tingkat Nasional).</span>
                        </li>
                        <li class="flex gap-3">
                            <i data-lucide="check-circle" class="text-emerald-500 shrink-0"></i>
                            <span>IPK Saat Ini: <strong>3.85 / 4.00</strong> di Telkom University Purwokerto.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-12" data-aos="fade-up">
                <div>
                    <h3 class="text-2xl font-bold mb-8 flex items-center gap-3">
                        <i data-lucide="graduation-cap" class="text-indigo-600"></i> Pendidikan Formal
                    </h3>
                    <div class="space-y-8 border-l-2 border-slate-200 pl-8 ml-4">
                        <div class="relative">
                            <div class="absolute -left-[41px] top-1 w-5 h-5 bg-indigo-600 rounded-full border-4 border-slate-50"></div>
                            <h4 class="text-xl font-bold">Teknik Informatika</h4>
                            <p class="text-indigo-600 font-semibold mb-2">Telkom University Purwokerto | 2023 - Present</p>
                            <p class="text-slate-600 text-sm leading-relaxed">Berfokus pada pengembangan sistem cerdas dan rekayasa perangkat lunak. Aktif sebagai staf prodi dan Content Creator internasional kampus.</p>
                        </div>
                        <div class="relative">
                            <div class="absolute -left-[41px] top-1 w-5 h-5 bg-slate-300 rounded-full border-4 border-slate-50"></div>
                            <h4 class="text-xl font-bold text-slate-400">Multimedia</h4>
                            <p class="text-slate-400 font-semibold mb-2">SMK Negeri 1 Kedawung Cirebon | 2020 - 2023</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-2xl font-bold mb-8 flex items-center gap-3">
                        <i data-lucide="briefcase" class="text-indigo-600"></i> Pengalaman Kerja
                    </h3>
                    <div class="space-y-8 border-l-2 border-slate-200 pl-8 ml-4 text-justify">
                        <div class="relative">
                            <div class="absolute -left-[41px] top-1 w-5 h-5 bg-indigo-600 rounded-full border-4 border-slate-50"></div>
                            <h4 class="text-xl font-bold">Content Creator</h4>
                            <p class="text-indigo-600 font-semibold mb-3">Laoban Kopitiam Cirebon | 2023 - Sekarang</p>
                            <ul class="text-slate-600 text-sm space-y-2 list-disc list-inside">
                                <li>Memproduksi 12 konten visual dan video bulanan secara konsisten.</li>
                                <li>Melakukan riset referensi konten viral (FYP) untuk meningkatkan jangkauan media sosial.</li>
                                <li>Menyusun skrip narasi dan rencana konten strategis yang selaras dengan branding merek.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection