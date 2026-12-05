<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduKampus LMS — Portal Pembelajaran Akademik Terpadu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400&family=Crimson+Pro:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>
<body class="min-h-screen bg-[#F7F6F2] text-[#181A1F] antialiased flex flex-col selection:bg-[#16324F] selection:text-white overflow-x-clip">

    {{-- Masthead Navigasi Publik --}}
    <header class="sticky top-0 z-50 bg-white border-b border-[#E4E1D8]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] rounded">
                <div class="w-9 h-9 rounded bg-[#16324F] text-white flex items-center justify-center font-editorial font-bold text-lg shrink-0">
                    E
                </div>
                <div class="leading-tight">
                    <span class="font-editorial font-bold text-lg text-[#181A1F] block">EduKampus</span>
                    <span class="text-[11px] text-[#555C68] block">SI2514024 &bull; Kelompok 06</span>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3" aria-label="Navigasi Utama">
                <a href="{{ route('tentang') }}" class="px-3.5 py-2 min-h-[40px] inline-flex items-center rounded-md text-xs sm:text-sm font-medium text-[#3A404A] hover:text-[#181A1F] hover:bg-[#EFECE4] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                    Tim Pengembang
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs sm:text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">dashboard</span>
                        <span>Buka Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs sm:text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">login</span>
                        <span>Masuk Portal</span>
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-14">

        {{-- Bagian 1: Editorial Hero + Direktori Peran --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start border-b border-[#DCD8CD] pb-12">
            <div class="lg:col-span-7 space-y-6">
                <p class="text-xs font-bold text-[#9A5B13]">
                    Semester Ganjil 2026/2027 &bull; Institut Teknologi Kalimantan
                </p>

                <h1 class="font-editorial text-4xl sm:text-5xl font-bold text-[#181A1F] tracking-tight leading-[1.12]">
                    Sistem Manajemen Pembelajaran Kampus yang Terstruktur dan Terotorisasi.
                </h1>

                <p class="text-[#555C68] text-base sm:text-lg leading-relaxed max-w-2xl">
                    EduKampus LMS menyatukan pengelolaan mata kuliah, distribusi bahan ajar privat, pengumpulan tugas berbatas tenggat, penilaian dosen, pengumuman kelas, dan notifikasi antrean asinkron dalam satu portal akademik berbasis Laravel 12.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] focus-visible:ring-offset-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                            <span>Menuju Dashboard Utama</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] focus-visible:ring-offset-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                            <span>Masuk ke Portal LMS</span>
                        </a>
                    @endauth

                    <a href="{{ route('tentang') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 min-h-[44px] rounded-md bg-white hover:bg-[#EFECE4] text-[#181A1F] font-semibold text-sm border border-[#DCD8CD] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                        <span>Tentang Kelompok 06</span>
                    </a>
                </div>
            </div>

            {{-- Panel Direktori Peran Sistem (Tabel Definisi Editorial) --}}
            <aside class="lg:col-span-5 bg-white border border-[#E4E1D8] border-t-4 border-t-[#16324F] rounded-lg p-6">
                <h2 class="font-editorial text-xl font-bold text-[#181A1F] pb-3 border-b border-[#E4E1D8]">
                    Pembagian Wewenang Pengguna
                </h2>

                <dl class="divide-y divide-[#EFECE4] text-sm mt-1">
                    <div class="py-3.5">
                        <dt class="font-bold text-[#181A1F] flex items-center justify-between">
                            <span>Administrator</span>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-rose-50 text-[#991B1B] border border-rose-200">admin</span>
                        </dt>
                        <dd class="text-xs text-[#555C68] mt-1 leading-relaxed">
                            Mengelola akun pengguna, penetapan peran, pembuatan mata kuliah, dan pendaftaran peserta kelas.
                        </dd>
                    </div>
                    <div class="py-3.5">
                        <dt class="font-bold text-[#181A1F] flex items-center justify-between">
                            <span>Dosen Pengampu</span>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-amber-50 text-[#9A5B13] border border-amber-200">dosen</span>
                        </dt>
                        <dd class="text-xs text-[#555C68] mt-1 leading-relaxed">
                            Mengunggah materi privat, menerbitkan tugas &amp; pengumuman kelas, memantau pengumpulan, dan menilai jawaban.
                        </dd>
                    </div>
                    <div class="pt-3.5">
                        <dt class="font-bold text-[#181A1F] flex items-center justify-between">
                            <span>Mahasiswa Terdaftar</span>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD]">mahasiswa</span>
                        </dt>
                        <dd class="text-xs text-[#555C68] mt-1 leading-relaxed">
                            Mengunduh modul kuliah, mengumpulkan berkas sebelum tenggat waktu, menerima notifikasi, dan melihat rekap nilai.
                        </dd>
                    </div>
                </dl>
            </aside>
        </section>

        {{-- Bagian 2: Arsitektur & Kemampuan Teknis dalam Format Ledger Editorial --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4 space-y-2">
                <h2 class="font-editorial text-2xl font-bold text-[#181A1F]">
                    Arsitektur Inti Sistem
                </h2>
                <p class="text-sm text-[#555C68] leading-relaxed">
                    Dirancang berfokus pada integritas otorisasi server, keandalan penyimpanan berkas privat, serta efisiensi kueri basis data.
                </p>
            </div>

            <div class="lg:col-span-8 bg-white border border-[#E4E1D8] rounded-lg divide-y divide-[#E4E1D8]">
                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-start gap-4">
                    <span class="font-mono text-xs font-bold text-[#16324F] bg-[#EFECE4] px-2.5 py-1 rounded shrink-0">01</span>
                    <div>
                        <h3 class="font-editorial text-lg font-bold text-[#181A1F]">Otorisasi Berlapis &amp; Penyimpanan Privat</h3>
                        <p class="text-xs sm:text-sm text-[#555C68] mt-1 leading-relaxed">
                            Enam Laravel Policy menjaga setiap rute Web dan endpoint API dari celah IDOR. Berkas materi ajar dan submission disimpan di disk privat di luar direktori publik dan hanya dapat diunduh melalui otorisasi <code class="font-mono text-[#16324F]">Gate::authorize()</code>.
                        </p>
                    </div>
                </div>

                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-start gap-4">
                    <span class="font-mono text-xs font-bold text-[#16324F] bg-[#EFECE4] px-2.5 py-1 rounded shrink-0">02</span>
                    <div>
                        <h3 class="font-editorial text-lg font-bold text-[#181A1F]">Antrean Asinkron &amp; Notifikasi Terarah</h3>
                        <p class="text-xs sm:text-sm text-[#555C68] mt-1 leading-relaxed">
                            Publikasi tugas, pengumuman kelas tersemat, dan pemberian nilai diproses di latar belakang menggunakan Database Queue Worker tanpa membebani halaman pengajar serta bebas dari kebocoran data nilai pada payload notifikasi.
                        </p>
                    </div>
                </div>

                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-start gap-4">
                    <span class="font-mono text-xs font-bold text-[#16324F] bg-[#EFECE4] px-2.5 py-1 rounded shrink-0">03</span>
                    <div>
                        <h3 class="font-editorial text-lg font-bold text-[#181A1F]">RESTful API v1 &amp; Pengujian Otomatis</h3>
                        <p class="text-xs sm:text-sm text-[#555C68] mt-1 leading-relaxed">
                            Menyediakan 15 endpoint REST API terautentikasi token Sanctum dengan rate limiting, eager loading anti-N+1 pada rekap nilai, dan terverifikasi oleh 124 pengujian unit serta feature test.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Bagian 3: Panduan Akses Akun Demo --}}
        @if (app()->environment(['local', 'testing']))
            <section class="bg-white border border-[#E4E1D8] rounded-lg p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E4E1D8] pb-4">
                    <div>
                        <h2 class="font-editorial text-xl font-bold text-[#181A1F]">Akun Demo Lingkungan Lokal</h2>
                        <p class="text-xs text-[#555C68] mt-0.5">Kredensial seeder bawaan untuk menguji alur Admin, Dosen, dan Mahasiswa secara lokal.</p>
                    </div>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                        Buka Halaman Login
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div class="p-4 rounded-md bg-[#F7F6F2] border border-[#E4E1D8] space-y-1">
                        <span class="font-bold text-[#991B1B]">Administrator</span>
                        <p class="font-semibold text-[#181A1F] text-sm">admin@kampuslms.test</p>
                        <p class="text-[#555C68]">Sandi lokal: <code class="font-mono text-[#181A1F]">password</code></p>
                    </div>

                    <div class="p-4 rounded-md bg-[#F7F6F2] border border-[#E4E1D8] space-y-1">
                        <span class="font-bold text-[#9A5B13]">Dosen</span>
                        <p class="font-semibold text-[#181A1F] text-sm">dosen@kampuslms.test</p>
                        <p class="text-[#555C68]">Sandi lokal: <code class="font-mono text-[#181A1F]">password</code></p>
                    </div>

                    <div class="p-4 rounded-md bg-[#F7F6F2] border border-[#E4E1D8] space-y-1">
                        <span class="font-bold text-[#16324F]">Mahasiswa</span>
                        <p class="font-semibold text-[#181A1F] text-sm">mahasiswa@kampuslms.test</p>
                        <p class="text-[#555C68]">Sandi lokal: <code class="font-mono text-[#181A1F]">password</code></p>
                    </div>
                </div>
            </section>
        @else
            <section class="bg-[#EFECE4] border border-[#DCD8CD] rounded-lg p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="font-editorial text-xl font-bold text-[#181A1F]">Akses Evaluasi Server Produksi</h2>
                    <p class="text-xs sm:text-sm text-[#555C68] mt-1">
                        Silakan masuk menggunakan akun evaluasi resmi (<code class="font-mono text-[#181A1F]">admin@kampuslms.test</code>, <code class="font-mono text-[#181A1F]">dosen@kampuslms.test</code>, atau <code class="font-mono text-[#181A1F]">mahasiswa@kampuslms.test</code>) sesuai kredensial pada dokumentasi deployment kelompok.
                    </p>
                </div>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-2.5 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs shrink-0 transition-colors">
                    Masuk ke Portal
                </a>
            </section>
        @endif

    </main>

    {{-- Footer --}}
    <footer class="mt-auto border-t border-[#DCD8CD] bg-white py-6 text-xs text-[#555C68]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p>&copy; 2026 EduKampus LMS &bull; SI2514024 Pemrograman Web</p>
            <p>Kelompok 06 &bull; Raihandy Wijaya, Tika Mila Wahyuni, Oktavia Nur Rahmadani, Shabrina Putri Az-Zahra</p>
        </div>
    </footer>

</body>
</html>
