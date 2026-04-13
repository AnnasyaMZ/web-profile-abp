<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annasya | @yield('title', 'Portofolio')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f8fafc; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans selection:bg-indigo-200 overflow-x-hidden pt-20">

    <nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md shadow-sm py-3">
        <div class="container mx-auto px-6 md:px-12 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent hover:scale-105 transition-transform" style="text-decoration: none;">
                Annasya.
            </a>
            
            <div class="hidden md:flex space-x-8 items-center">
                <a href="{{ route('home') }}" class="text-sm font-bold transition-colors {{ request()->routeIs('home') ? 'text-indigo-600 border-b-2 border-indigo-600 pb-1' : 'text-slate-600 hover:text-indigo-600' }}" style="text-decoration: none;">Home</a>
                <a href="{{ route('about') }}" class="text-sm font-bold transition-colors {{ request()->routeIs('about') ? 'text-indigo-600 border-b-2 border-indigo-600 pb-1' : 'text-slate-600 hover:text-indigo-600' }}" style="text-decoration: none;">About</a>
                <a href="{{ route('resume') }}" class="text-sm font-bold transition-colors {{ request()->routeIs('resume') ? 'text-indigo-600 border-b-2 border-indigo-600 pb-1' : 'text-slate-600 hover:text-indigo-600' }}" style="text-decoration: none;">Resume</a>
                <a href="{{ route('projects') }}" class="text-sm font-bold transition-colors {{ request()->routeIs('projects') ? 'text-indigo-600 border-b-2 border-indigo-600 pb-1' : 'text-slate-600 hover:text-indigo-600' }}" style="text-decoration: none;">Projects</a>
                <a href="{{ route('contact') }}" class="text-sm font-bold transition-colors {{ request()->routeIs('contact') ? 'text-indigo-600 border-b-2 border-indigo-600 pb-1' : 'text-slate-600 hover:text-indigo-600' }}" style="text-decoration: none;">Contact</a>
                
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#infoModal">
                    Info Web
                </button>
            </div>
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-400 py-8 text-center text-sm">
        <p>&copy; {{ date('Y') }} Annasya Maulafidatu Zahra. Dirancang dengan Laravel, Tailwind, & Bootstrap 5.</p>
    </footer>

    <a href="https://wa.me/6281234567890?text=Halo%20Annasya!" target="_blank" rel="noopener noreferrer" class="fixed bottom-6 right-6 p-4 bg-emerald-500 text-white rounded-full shadow-lg hover:bg-emerald-600 hover:scale-110 hover:shadow-xl transition-all z-50 flex items-center justify-center animate-bounce group" title="Chat dengan Saya" style="text-decoration: none;">
        <i data-lucide="message-circle" style="width: 24px; height: 24px;"></i>
    </a>

    <div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary" id="infoModalLabel">Detail Teknologi Web</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-secondary" style="font-size: 0.95rem;">
                    <p>Website portofolio ini memenuhi 7 kriteria teknologi utama:</p>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item bg-transparent">✅ <strong>HTML & CSS</strong> (Dasar tampilan)</li>
                        <li class="list-group-item bg-transparent">✅ <strong>Tailwind CSS</strong> (Styling UI modern)</li>
                        <li class="list-group-item bg-transparent">✅ <strong>Bootstrap 5</strong> (Komponen Modal & Tombol ini)</li>
                        <li class="list-group-item bg-transparent">✅ <strong>JavaScript</strong> (Animasi AOS & Ikon)</li>
                        <li class="list-group-item bg-transparent">✅ <strong>PHP & Laravel</strong> (Arsitektur MVC & Blade)</li>
                    </ul>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 50 });
        lucide.createIcons();
    </script>
</body>
</html>