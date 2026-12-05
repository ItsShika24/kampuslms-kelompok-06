<x-layout title="Tentang EduKampus">

    <div class="space-y-8">

        {{-- Header Tentang Layanan --}}
        <header class="border-b border-[#DCD8CD] pb-6 space-y-2">
            <p class="text-xs font-bold text-[#9A5B13]">
                Semester Ganjil 2026/2027 &bull; Portal Pembelajaran Daring
            </p>
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold tracking-tight text-[#181A1F]">
                Tentang EduKampus
            </h1>
            <p class="text-[#555C68] text-sm sm:text-base leading-relaxed max-w-3xl">
                Portal pembelajaran daring untuk mendukung pengelolaan kelas, distribusi materi kuliah, pengumpulan tugas, pengumuman dosen, dan pencatatan rekap nilai akademik.
            </p>
        </header>

        {{-- Direktori Tim Pengelola --}}
        <section class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E4E1D8] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="font-editorial text-xl font-bold text-[#181A1F]">
                        Tim Pengembang Portal
                    </h2>
                    <p class="text-xs text-[#555C68] mt-0.5">
                        Pengembang dan pengelola layanan EduKampus
                    </p>
                </div>
                <span class="text-xs font-bold text-[#16324F] bg-[#EFECE4] px-3 py-1 rounded border border-[#DCD8CD] self-start sm:self-auto">
                    Kelompok 06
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
                            <p class="text-xs font-bold text-[#9A5B13] mt-0.5">Pengembangan Sistem &amp; Layanan API</p>
                            <p class="text-xs text-[#555C68] mt-1.5 leading-relaxed">
                                Menangani integrasi alur perkuliahan, layanan pertukaran data, dan pengujian kualitas portal.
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
                            <p class="text-xs font-bold text-[#16324F] mt-0.5">Antarmuka &amp; Pengalaman Pengguna</p>
                            <p class="text-xs text-[#555C68] mt-1.5 leading-relaxed">
                                Merancang tampilan halaman kuliah, formulir akademik, serta kenyamanan akses di berbagai ukuran layar.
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
                            <p class="text-xs font-bold text-[#16324F] mt-0.5">Keamanan Akses &amp; Infrastruktur</p>
                            <p class="text-xs text-[#555C68] mt-1.5 leading-relaxed">
                                Mengatur hak akses pengguna, keamanan berkas pembelajaran, dan kesiapan server layanan.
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
                            <p class="text-xs font-bold text-[#16324F] mt-0.5">Basis Data &amp; Notifikasi</p>
                            <p class="text-xs text-[#555C68] mt-1.5 leading-relaxed">
                                Mengelola struktur data perkuliahan, rekap nilai kelas, serta sistem pemberitahuan tugas dan pengumuman.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

</x-layout>