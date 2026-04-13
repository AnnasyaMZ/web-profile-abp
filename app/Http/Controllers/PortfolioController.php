<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    // Data global bisa ditaruh di sini agar mudah dipanggil
    private $skills = ['HTML/CSS/JS', 'PHP', 'Laravel', 'React JS', 'Java', 'Python', 'MySQL', 'Git & GitHub', 'Machine Learning', 'Deep Learning', 'Figma (UI/UX)', 'Arduino (IoT)'];
    
    private $projects = [
        [
            'judul' => 'KopiKita — Coffee Shop', 
            'deskripsi' => 'Website Coffee Shop dengan fokus pada branding dan UI/UX. Dibangun dengan HTML, CSS, JS untuk Frontend, dan Java & SQL untuk Backend.', 
            'tag1' => 'Web Dev', 'tag2' => 'Java/SQL', 'ikon' => 'coffee', 'warna_bg' => 'from-amber-400 to-orange-600',
            'repo' => null
        ],
        [
            'judul' => 'Gradia — Academic Management', 
            'deskripsi' => 'Website manajemen akademik mahasiswa. Meliputi perancangan UI/UX di Figma (Desktop & Mobile) hingga copywriting dan user flow.', 
            'tag1' => 'UI/UX Design', 'tag2' => 'Figma', 'ikon' => 'layout', 'warna_bg' => 'from-blue-500 to-indigo-600',
            'repo' => null
        ],
        [
            'judul' => 'BrailleTek — IoT Tunanetra', 
            'deskripsi' => 'Sistem IoT sederhana untuk membantu anak tunanetra. Menggunakan Arduino Uno untuk sensor dan Python untuk memproses data serial.', 
            'tag1' => 'IoT', 'tag2' => 'Python', 'ikon' => 'cpu', 'warna_bg' => 'from-teal-400 to-emerald-600',
            'repo' => null
        ],

        [
            'judul' => 'Simonting — Sistem Monitoring Stunting', 
            'deskripsi' => 'Sistem monitoring yang mengintegrasikan sensor IoT dengan web dashboard untuk melacak pertumbuhan anak dan mendeteksi indikasi stunting.', 
            'tag1' => 'IoT', 'tag2' => 'Web Dashboard', 'ikon' => 'activity', 'warna_bg' => 'from-rose-400 to-red-500',
            'repo' => 'AnnasyaMZ/simonting'
        ],
        [
            'judul' => 'Simonita — Sistem Monitoring Balita', 
            'deskripsi' => 'Aplikasi web pencatatan kader Posyandu (Desa Ledug). Antarmuka dirancang khusus mengadaptasi estetika visual dan struktur "Buku KIA".', 
            'tag1' => 'Web Dev', 'tag2' => 'UI/UX', 'ikon' => 'users', 'warna_bg' => 'from-pink-400 to-fuchsia-500',
            'repo' => 'AnnasyaMZ/simonita'
        ],
        [
            'judul' => 'LAO-HAO ', 
            'deskripsi' => 'Proyek kolaborasi tim yang dikembangkan bersama dan di-hosting melalui GitHub untuk version control.', 
            'tag1' => 'Collaboration', 'tag2' => 'Git', 'ikon' => 'git-merge', 'warna_bg' => 'from-violet-500 to-purple-600',
            'repo' => 'Lilysa12/LAO-HAO'
        ],
        [
            'judul' => 'Cabung & Rarasajine', 
            'deskripsi' => 'Koleksi repositori proyek eksplorasi dan pengembangan web yang tersimpan secara terpusat di GitHub.', 
            'tag1' => 'Eksplorasi', 'tag2' => 'PHP', 'ikon' => 'folder-git-2', 'warna_bg' => 'from-slate-600 to-gray-800',
            'repo' => 'AnnasyaMZ/cabung'
        ]
    ];

    public function home() { 
        // Karena nama file kamu portfolio.blade.php dan tidak di dalam folder pages
        return view('portfolio'); }
    
    public function about() { 
        // Mengarah ke resources/views/about.blade.php
        return view('about', ['skills' => $this->skills]); 
    }
    
    public function resume() { 
        // Mengarah ke resources/views/resume.blade.php
        return view('resume'); 
    }
    
    public function projects() { 
        // Mengarah ke resources/views/projects.blade.php
        return view('projects', ['projects' => $this->projects]); 
    }
    
    public function contact() { 
    // Mengarah ke resources/views/contact.blade.php
    return view('contact'); 
}
}