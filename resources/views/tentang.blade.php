<x-layout title="Tentang EduKampus LMS">

    <div class="space-y-8">

        {{-- Header Editorial Tentang Sistem --}}
        <header class="border-b border-[#DCD8CD] pb-6 space-y-2">
            <p class="text-xs font-bold text-[#9A5B13]">
                SI2514024 Pemrograman Web &bull; Semester Ganjil 2026/2027
            </p>
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold tracking-tight text-[#181A1F]">
                Tentang EduKampus LMS
            </h1>
            <p class="text-[#555C68] text-sm sm:text-base leading-relaxed max-w-3xl">
                Sistem Manajemen Pembelajaran Kampus berbasis Laravel 12 yang mengutamakan pemisahan otorisasi multi-peran, keamanan berkas privat, antrean notifikasi asinkron, dan integrasi RESTful API v1.
            </p>
        </header>

        {{-- Direktori Tim Pengembang (Kelompok 06) --}}
        <section class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E4E1D8] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="font-editorial text-xl font-bold text-[#181A1F]">
                        Tim Pengembang &bull; Kelompok 06
                    </h2>
                    <p class="text-xs text-[#555C68] mt-0.5">
                        Pembagian tanggung jawab arsitektur dan modul pada Proyek EduKampus LMS
                    </p>
                </div>
                <span class="text-xs font-bold text-[#16324F] bg-[#EFECE4] px-3 py-1 rounded border border-[#DCD8CD] self-start sm:self-auto">
                    4 Anggota Aktif
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-[#E4E1D8]">
                <div class="divide-y divide-[#E4E1D8]">
                    {{-- Member 1: Raihandy Wijaya --}}
                    <div class="p-6 flex items-start gap-4">
                        <div class="w-10 h-10 rounded bg-[#16324F] text-white flex items-center justify-center font-editorial font-bold text-sm shrink-0">
                            RW
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-editorial text-lg font-bold text-[#181A1F]">Raihandy Wijaya</h3>
                                <span class="font-mono text-xs text-[#555C68]">10241064</span>
                            </div>
                            <p class="text-xs font-bold text-[#9A5B13] mt-0.5">Fullstack &amp; REST API Lead</p>
                            <p class="text-xs text-[#555C68] mt-1.5 leading-relaxed">
                                Implementasi RESTful API Sanctum v1, audit keamanan produksi, uji integrasi end-to-end, dan pemformatan akhir kode.
                            </p>
                        </div>
                    </div>

                    {{-- Member 3: Oktavia Nur Rahmadani --}}
                    <div class="p-6 flex items-start gap-4">
                        <div class="w-10 h-10 rounded bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] flex items-center justify-center font-editorial font-bold text-sm shrink-0">
                            OR
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-editorial text-lg font-bold text-[#181A1F]">Oktavia Nur Rahmadani</h3>
                                <span class="font-mono text-xs text-[#555C68]">10241060</span>
                            </div>
                            <p class="text-xs font-bold text-[#16324F] mt-0.5">Frontend &amp; QA Lead</p>
                            <p class="text-xs text-[#555C68] mt-1.5 leading-relaxed">
                                Antarmuka responsif Blade, validasi Form Request, skrip otomasi deployment, serta pengujian mobile QA.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="divide-y divide-[#E4E1D8]">
                    {{-- Member 2: Tika Mila Wahyuni --}}
                    <div class="p-6 flex items-start gap-4">
                        <div class="w-10 h-10 rounded bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] flex items-center justify-center font-editorial font-bold text-sm shrink-0">
                            TW
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-editorial text-lg font-bold text-[#181A1F]">Tika Mila Wahyuni</h3>
                                <span class="font-mono text-xs text-[#555C68]">10241070</span>
                            </div>
                            <p class="text-xs font-bold text-[#16324F] mt-0.5">Backend &amp; Security Lead</p>
                            <p class="text-xs text-[#555C68] mt-1.5 leading-relaxed">
                                Perancangan 6 Laravel Policy, mitigasi IDOR, konfigurasi Dockerfile produksi, dan pipeline CI/CD GitHub Actions.
                            </p>
                        </div>
                    </div>

                    {{-- Member 4: Shabrina Putri Az-Zahra --}}
                    <div class="p-6 flex items-start gap-4">
                        <div class="w-10 h-10 rounded bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] flex items-center justify-center font-editorial font-bold text-sm shrink-0">
                            SA
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-editorial text-lg font-bold text-[#181A1F]">Shabrina Putri Az-Zahra</h3>
                                <span class="font-mono text-xs text-[#555C68]">10241066</span>
                            </div>
                            <p class="text-xs font-bold text-[#16324F] mt-0.5">Database &amp; Async Lead</p>
                            <p class="text-xs text-[#555C68] mt-1.5 leading-relaxed">
                                Skema migrasi &amp; indeks B-Tree, worker Supervisor queue notifikasi, optimisasi kueri, dan penanganan error.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

</x-layout>
