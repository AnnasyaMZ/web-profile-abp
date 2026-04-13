@extends('layouts.main')
@section('title', 'Tentang Saya')
@section('content')
<section class="py-20">
    <div class="container mx-auto px-6 max-w-5xl">
        <div class="flex flex-col items-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl font-bold text-slate-900 mb-4">Mengenal Annasya</h2>
            <div class="w-24 h-1.5 bg-indigo-600 rounded-full"></div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-16 items-start">
            <div data-aos="fade-right">
                <h3 class="text-2xl font-bold text-slate-800 mb-6">Perjalanan Karir & Akademik</h3>
                <div class="space-y-4 text-slate-600 leading-relaxed text-justify">
                    <p>
                        Ketertarikan saya pada dunia teknologi dan desain dimulai sejak saya menempuh pendidikan di <strong>SMK Negeri 1 Kedawung Cirebon</strong> jurusan Multimedia. Di sana, saya menyadari bahwa teknologi bukan hanya tentang fungsionalitas, tetapi juga tentang bagaimana sebuah karya dapat menyentuh aspek visual dan emosional pengguna.
                    </p>
                    <p>
                        Kini, sebagai mahasiswi <strong>Teknik Informatika di Telkom University Purwokerto</strong>, saya menggabungkan dasar kreatif tersebut dengan keahlian teknis yang lebih dalam. Saya tidak hanya merancang antarmuka yang indah (UI/UX), tetapi juga membangun logika sistem yang kuat menggunakan framework seperti <strong>Laravel dan React</strong>.
                    </p>
                    <p>
                        Selain akademik, saya aktif berperan sebagai <em>Content Creator</em> dan staf mahasiswa, yang mengasah kemampuan kepemimpinan dan komunikasi saya dalam lingkungan profesional.
                    </p>
                </div>
            </div>
            
            <div data-aos="fade-left">
                <h3 class="text-2xl font-bold text-slate-800 mb-6">Visi & Fokus</h3>
                <div class="bg-indigo-600 p-8 rounded-3xl text-white shadow-xl relative overflow-hidden">
                    <i data-lucide="quote" class="absolute -top-4 -left-4 w-20 h-20 opacity-10"></i>
                    <p class="text-lg italic mb-6 relative z-10">"Saya percaya bahwa integrasi antara desain yang intuitif dan kecerdasan buatan adalah kunci masa depan teknologi yang inklusif."</p>
                    <div class="flex items-center gap-4 relative z-10">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                            <i data-lucide="brain" class="text-white"></i>
                        </div>
                        <div>
                            <p class="font-bold">Annasya Maulafidatu Zahra</p>
                            <p class="text-sm text-indigo-200">Creative Tech Developer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection