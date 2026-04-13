@extends('layouts.main')
@section('title', 'Hubungi Saya')

@section('content')
<section class="py-24 bg-white min-h-screen">
    <div class="container mx-auto px-6 max-w-6xl">
        
        <div class="flex flex-col items-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl font-bold text-slate-900 mb-4">Mari Berdiskusi</h2>
            <div class="w-24 h-1.5 bg-indigo-600 rounded-full"></div>
            <p class="text-slate-600 mt-6 text-center max-w-2xl text-lg">
                Apakah Anda memiliki proyek menarik, pertanyaan seputar IT, atau hanya ingin menyapa? Saya selalu terbuka untuk obrolan baru.
            </p>
        </div>

        <div class="grid lg:grid-cols-3 gap-12">
            
            <div class="lg:col-span-1 space-y-8" data-aos="fade-right">
                <h3 class="text-2xl font-bold text-slate-800 mb-6">Detail Kontak</h3>
                
                <div class="flex items-start gap-4 p-6 bg-slate-50 rounded-3xl border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="p-3 bg-white rounded-2xl text-indigo-600 shadow-sm">
                        <i data-lucide="mail"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Email</p>
                        <a href="mailto:annasya@mail.com" class="text-lg font-bold text-slate-700 hover:text-indigo-600 transition-colors">annasya@mail.com</a>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-6 bg-emerald-50 rounded-3xl border border-emerald-100 hover:shadow-md transition-shadow">
                    <div class="p-3 bg-white rounded-2xl text-emerald-600 shadow-sm">
                        <i data-lucide="message-circle"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-emerald-400 uppercase tracking-wider">WhatsApp</p>
                        <a href="https://wa.me/6281234567890" target="_blank" class="text-lg font-bold text-emerald-800">+62 812-3456-7890</a>
                    </div>
                </div>

                <div class="flex flex-col gap-4 p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-3xl border border-pink-100 hover:shadow-md transition-all group">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-white rounded-2xl text-pink-600 shadow-sm group-hover:scale-110 transition-transform">
                            <i data-lucide="instagram"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-pink-400 uppercase tracking-wider">Instagram</p>
                            <p class="text-lg font-bold text-slate-700">@nasyxmz_</p>
                        </div>
                    </div>
                    <a href="https://www.instagram.com/nasyxmz_/" target="_blank" class="w-full py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white text-center rounded-xl font-bold text-sm shadow-lg shadow-pink-200 hover:opacity-90 transition-all flex items-center justify-center gap-2">
                        Kunjungi Profil <i data-lucide="external-link" style="width: 16px;"></i>
                    </a>
                </div>

                <div class="p-8 bg-indigo-600 rounded-3xl text-white shadow-xl">
                    <h4 class="text-xl font-bold mb-4">Platform Profesional</h4>
                    <p class="text-indigo-100 mb-6 text-sm">Terhubung secara profesional melalui platform berikut.</p>
                    <div class="flex gap-4">
                        <a href="https://github.com/AnnasyaMZ" target="_blank" class="p-3 bg-white/10 hover:bg-white/20 rounded-xl transition-all"><i data-lucide="github"></i></a>
                        <a href="#" class="p-3 bg-white/10 hover:bg-white/20 rounded-xl transition-all"><i data-lucide="linkedin"></i></a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2" data-aos="fade-left">
                <div class="bg-white p-8 md:p-12 rounded-3xl border border-slate-100 shadow-sm">
                    <h3 class="text-2xl font-bold text-slate-800 mb-8">Kirim Pesan Langsung</h3>
                    
                    <form action="#" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-500 ml-1">Nama Lengkap</label>
                                <input type="text" name="name" placeholder="Masukkan nama Anda" 
                                    class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-500 ml-1">Alamat Email</label>
                                <input type="email" name="email" placeholder="email@anda.com" 
                                    class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition-all">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-500 ml-1">Subjek</label>
                            <input type="text" name="subject" placeholder="Apa yang ingin Anda bicarakan?" 
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-500 ml-1">Pesan</label>
                            <textarea name="message" rows="5" placeholder="Tuliskan pesan Anda di sini..." 
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition-all resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full md:w-auto px-10 py-4 bg-indigo-600 text-white font-bold rounded-2xl hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                            Kirim Pesan <i data-lucide="send" style="width: 20px; height: 20px;"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection