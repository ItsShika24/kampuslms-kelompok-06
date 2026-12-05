<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduKampus — Portal Perkuliahan Daring</title>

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
                    <span class="text-[11px] text-[#555C68] block">Portal Perkuliahan Daring</span>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3" aria-label="Navigasi Utama">
                <a href="{{ route('tentang') }}" class="px-3.5 py-2 min-h-[40px] inline-flex items-center rounded-md text-xs sm:text-sm font-medium text-[#3A404A] hover:text-[#181A1F] hover:bg-[#EFECE4] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                    Tentang
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs sm:text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">dashboard</span>
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs sm:text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">login</span>
                        <span>Masuk</span>
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-14">

        {{-- Bagian 1: Hero & Akses Pengguna --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start border-b border-[#DCD8CD] pb-12">
            <div class="lg:col-span-7 space-y-6">
                <p class="text-xs font-bold text-[#9A5B13]">
                    Semester Ganjil 2026/2027 &bull; Layanan Pembelajaran Akademik
                </p>

                <h1 class="font-editorial text-4xl sm:text-5xl font-bold text-[#181A1F] tracking-tight leading-[1.12]">
                    Ruang Belajar &amp; Administrasi Perkuliahan Daring.
                </h1>

                <p class="text-[#555C68] text-base sm:text-lg leading-relaxed max-w-2xl">
                    Akses materi ajar per pertemuan, kumpulkan tugas sebelum tenggat waktu, baca pengumuman kelas dari dosen, dan pantau perkembangan nilai Anda sepanjang semester.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] focus-visible:ring-offset-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] focus-visible:ring-offset-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                            <span>Masuk ke Portal</span>
                        </a>
                    @endauth

                    <a href="{{ route('tentang') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 min-h-[44px] rounded-md bg-white hover:bg-[#EFECE4] text-[#181A1F] font-semibold text-sm border border-[#DCD8CD] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                        <span>Informasi Portal</span>
                    </a>
                </div>
            </div>

            {{-- Panel Panduan Layanan Berdasarkan Peran --}}
            <aside class="lg:col-span-5 bg-white border border-[#E4E1D8] border-t-4 border-t-[#16324F] rounded-lg p-6">
                <h2 class="font-editorial text-xl font-bold text-[#181A1F] pb-3 border-b border-[#E4E1D8]">
                    Akses Portal Akademik
                </h2>

                <dl class="divide-y divide-[#EFECE4] text-sm mt-1">
                    <div class="py-3.5">
                        <dt class="font-bold text-[#181A1F]">Mahasiswa</dt>
                        <dd class="text-xs text-[#555C68] mt-1 leading-relaxed">
                            Mengunduh bahan kuliah, mengumpulkan berkas tugas, menerima pengumuman kelas, serta melihat nilai dan catatan dosen.
                        </dd>
                    </div>
                    <div class="py-3.5">
                        <dt class="font-bold text-[#181A1F]">Dosen Pengampu</dt>
                        <dd class="text-xs text-[#555C68] mt-1 leading-relaxed">
                            Mengunggah modul pembelajaran, membuat jadwal tugas, mempublikasikan pengumuman kelas, dan memberikan penilaian.
                        </dd>
                    </div>
                    <div class="pt-3.5">
                        <dt class="font-bold text-[#181A1F]">Administrator Akademik</dt>
                        <dd class="text-xs text-[#555C68] mt-1 leading-relaxed">
                            Mengelola daftar mata kuliah semester berjalan, penugasan dosen, peserta kelas, dan akun pengguna portal.
                        </dd>
                    </div>
                </dl>
            </aside>
        </section>

        {{-- Bagian 2: Layanan Utama Perkuliahan --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4 space-y-2">
                <h2 class="font-editorial text-2xl font-bold text-[#181A1F]">
                    Aktivitas Perkuliahan
                </h2>
                <p class="text-sm text-[#555C68] leading-relaxed">
                    Seluruh kebutuhan belajar mengajar harian terpusat dalam ruang kelas digital per mata kuliah.
                </p>
            </div>

            <div class="lg:col-span-8 bg-white border border-[#E4E1D8] rounded-lg divide-y divide-[#E4E1D8]">
                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-start gap-4">
                    <span class="font-mono text-xs font-bold text-[#16324F] bg-[#EFECE4] px-2.5 py-1 rounded shrink-0">01</span>
                    <div>
                        <h3 class="font-editorial text-lg font-bold text-[#181A1F]">Materi &amp; Referensi Kuliah</h3>
                        <p class="text-xs sm:text-sm text-[#555C68] mt-1 leading-relaxed">
                            Unduh slide perkuliahan, modul praktikum, dan tautan referensi tambahan yang dibagikan dosen di setiap kelas.
                        </p>
                    </div>
                </div>

                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-start gap-4">
                    <span class="font-mono text-xs font-bold text-[#16324F] bg-[#EFECE4] px-2.5 py-1 rounded shrink-0">02</span>
                    <div>
                        <h3 class="font-editorial text-lg font-bold text-[#181A1F]">Pengumpulan &amp; Evaluasi Tugas</h3>
                        <p class="text-xs sm:text-sm text-[#555C68] mt-1 leading-relaxed">
                            Kirim berkas tugas sebelum batas waktu berakhir, periksa status ketepatan pengumpulan, dan terima umpan balik langsung dari pengajar.
                        </p>
                    </div>
                </div>

                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-start gap-4">
                    <span class="font-mono text-xs font-bold text-[#16324F] bg-[#EFECE4] px-2.5 py-1 rounded shrink-0">03</span>
                    <div>
                        <h3 class="font-editorial text-lg font-bold text-[#181A1F]">Pengumuman &amp; Rekap Nilai</h3>
                        <p class="text-xs sm:text-sm text-[#555C68] mt-1 leading-relaxed">
                            Ikuti pemberitahuan tugas baru, pengumuman penting kelas, dan tinjau rekapitulasi nilai Anda secara berkala.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Bagian 3: Informasi Akses Demo --}}
        <section class="bg-white border border-[#E4E1D8] rounded-lg p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E4E1D8] pb-4">
                <div>
                    <h2 class="font-editorial text-xl font-bold text-[#181A1F]">Akses Akun Demo</h2>
                    <p class="text-xs text-[#555C68] mt-0.5">Pilih salah satu akun berikut atau gunakan tombol isi cepat di halaman masuk portal.</p>
                </div>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors shrink-0">
                    Buka Halaman Login
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div class="p-4 rounded-md bg-[#F7F6F2] border border-[#E4E1D8] space-y-1">
                    <span class="font-bold text-[#991B1B]">Administrator</span>
                    <p class="font-semibold text-[#181A1F] text-sm">admin@kampuslms.test</p>
                    <p class="text-[#555C68]">Kata sandi: <code class="font-mono text-[#181A1F]">password</code></p>
                </div>

                <div class="p-4 rounded-md bg-[#F7F6F2] border border-[#E4E1D8] space-y-1">
                    <span class="font-bold text-[#9A5B13]">Dosen</span>
                    <p class="font-semibold text-[#181A1F] text-sm">dosen@kampuslms.test</p>
                    <p class="text-[#555C68]">Kata sandi: <code class="font-mono text-[#181A1F]">password</code></p>
                </div>

                <div class="p-4 rounded-md bg-[#F7F6F2] border border-[#E4E1D8] space-y-1">
                    <span class="font-bold text-[#16324F]">Mahasiswa</span>
                    <p class="font-semibold text-[#181A1F] text-sm">mahasiswa@kampuslms.test</p>
                    <p class="text-[#555C68]">Kata sandi: <code class="font-mono text-[#181A1F]">password</code></p>
                </div>
            </div>
        </section>

    </main>

    {{-- Footer --}}
    <footer class="mt-auto border-t border-[#DCD8CD] bg-white py-6 text-xs text-[#555C68]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p>&copy; {{ date('Y') }} EduKampus &bull; Portal Pembelajaran Daring</p>
            <a href="{{ route('tentang') }}" class="text-[#16324F] font-semibold hover:underline">Tentang Layanan</a>
        </div>
    </footer>

</body>
</html>