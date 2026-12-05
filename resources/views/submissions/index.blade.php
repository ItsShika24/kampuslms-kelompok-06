<x-layout title="Pengumpulan & Penilaian Tugas - EduKampus">

    <div class="space-y-6">

        {{-- Header Section --}}
        <header class="border-b border-[#DCD8CD] pb-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <nav class="flex items-center gap-1.5 text-xs text-[#6B7280] font-semibold uppercase tracking-wider mb-2">
                    <span>Akademik</span>
                    <span>/</span>
                    <span class="text-[#16324F]">Pengumpulan &amp; Penilaian</span>
                </nav>
                <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-[#181A1F] tracking-tight">
                    @if ($role === 'mahasiswa')
                        Tugas &amp; Nilai Saya
                    @elseif ($role === 'dosen')
                        Penilaian Pengumpulan Mahasiswa
                    @else
                        Semua Pengumpulan Tugas
                    @endif
                </h1>
                <p class="text-xs sm:text-sm text-[#555C68] mt-1">
                    @if ($role === 'mahasiswa')
                        Pantau riwayat pengerjaan tugas, waktu kumpul, perolehan nilai, dan umpan balik dosen pengampu.
                    @elseif ($role === 'dosen')
                        Periksa berkas tugas mahasiswa dari seluruh mata kuliah yang Anda ampu dan berikan nilai secara langsung.
                    @else
                        Seluruh rekaman pengumpulan tugas mahasiswa di sistem EduKampus.
                    @endif
                </p>
            </div>

            {{-- Filter Status Penilaian --}}
            <div class="inline-flex flex-wrap items-center gap-1 bg-[#FAF9F6] border border-[#DCD8CD] p-1 rounded-md text-xs font-semibold shrink-0 self-start sm:self-auto max-w-full">
                <a href="{{ route('submissions.index') }}"
                   class="px-3.5 py-2 rounded transition-colors {{ !request()->filled('status') ? 'bg-[#16324F] text-white font-bold' : 'text-[#555C68] hover:text-[#181A1F]' }}">
                    Semua
                </a>
                <a href="{{ route('submissions.index', ['status' => 'ungraded']) }}"
                   class="px-3.5 py-2 rounded transition-colors {{ request('status') === 'ungraded' ? 'bg-[#16324F] text-white font-bold' : 'text-[#555C68] hover:text-[#181A1F]' }}">
                    Belum Dinilai
                </a>
                <a href="{{ route('submissions.index', ['status' => 'graded']) }}"
                   class="px-3.5 py-2 rounded transition-colors {{ request('status') === 'graded' ? 'bg-[#16324F] text-white font-bold' : 'text-[#555C68] hover:text-[#181A1F]' }}">
                    Sudah Dinilai
                </a>
            </div>
        </header>

        {{-- Daftar Pengumpulan Tugas --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
            @if ($submissions->isEmpty())
                <div class="p-12 sm:p-16 text-center">
                    <span class="material-symbols-outlined text-4xl text-[#9CA3AF] mb-3 inline-block" aria-hidden="true">inbox</span>
                    <h3 class="font-editorial text-lg font-bold text-[#181A1F]">
                        {{ request()->filled('status') ? 'Tidak ada pengumpulan yang cocok' : 'Belum ada pengumpulan tugas' }}
                    </h3>
                    <p class="text-xs text-[#555C68] mt-1 max-w-sm mx-auto">
                        @if (request()->filled('status'))
                            Tidak ada data pengumpulan untuk status filter yang dipilih.
                        @elseif ($role === 'mahasiswa')
                            Anda belum mengumpulkan tugas apa pun. Buka mata kuliah Anda untuk melihat tugas yang tersedia.
                        @else
                            Belum ada berkas tugas yang dikumpulkan oleh mahasiswa pada kelas Anda.
                        @endif
                    </p>
                    <div class="mt-5 flex flex-wrap items-center justify-center gap-2">
                        @if (request()->filled('status'))
                            <a href="{{ route('submissions.index') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] border border-[#DCD8CD] text-[#181A1F] font-semibold text-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
                                Tampilkan Semua Pengumpulan
                            </a>
                        @elseif ($role === 'mahasiswa')
                            <a href="{{ route('mata-kuliah.index') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">menu_book</span>
                                Lihat Mata Kuliah
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-[11px] font-bold text-[#555C68] uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                @if ($role !== 'mahasiswa')
                                    <th class="px-6 py-3">Mahasiswa</th>
                                @endif
                                <th class="px-6 py-3">Tugas &amp; Mata Kuliah</th>
                                <th class="px-6 py-3">Waktu Pengumpulan</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="px-6 py-3 text-center">Nilai</th>
                                <th class="px-6 py-3 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE4]">
                            @foreach ($submissions as $index => $sub)
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="px-6 py-4 text-xs font-medium text-[#6B7280] tabular-nums">
                                        {{ $submissions->firstItem() + $index }}
                                    </td>

                                    {{-- Kolom Mahasiswa (Dosen & Admin) --}}
                                    @if ($role !== 'mahasiswa')
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-[#181A1F] break-words max-w-xs">{{ $sub->student->name ?? 'Mahasiswa' }}</p>
                                            <p class="text-xs text-[#6B7280] font-mono mt-0.5 break-all">
                                                {{ $sub->student->nim_nip ?? '-' }} &bull; {{ $sub->student->email ?? '-' }}
                                            </p>
                                        </td>
                                    @endif

                                    {{-- Tugas & MK --}}
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-[#181A1F] leading-snug break-words max-w-xs">
                                            {{ $sub->assignment->title ?? 'Tugas' }}
                                        </p>
                                        <p class="text-xs text-[#555C68] mt-0.5 font-medium break-words max-w-xs">
                                            {{ $sub->assignment->course->name ?? 'Mata Kuliah' }}
                                            <span class="font-mono text-[#6B7280]">({{ $sub->assignment->course->code ?? '-' }})</span>
                                        </p>
                                    </td>

                                    {{-- Waktu --}}
                                    <td class="px-6 py-4 text-xs text-[#555C68] font-medium whitespace-nowrap">
                                        <div class="flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[15px] text-[#6B7280]" aria-hidden="true">schedule</span>
                                            {{ $sub->submitted_at ? $sub->submitted_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                                        </div>
                                    </td>

                                    {{-- Status Tepat Waktu / Terlambat --}}
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        @if ($sub->is_late)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-semibold bg-amber-50 text-[#9A5B13] border border-amber-200">
                                                Terlambat
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                Tepat Waktu
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Nilai --}}
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        @if ($sub->grade)
                                            <div class="inline-flex items-baseline gap-1 px-2.5 py-0.5 rounded bg-emerald-50 text-emerald-800 font-bold text-xs border border-emerald-200 tabular-nums">
                                                {{ $sub->grade->score }}
                                                <span class="text-[10px] font-normal text-emerald-700">/ {{ $sub->assignment->max_score }}</span>
                                            </div>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-semibold bg-[#EFECE4] text-[#555C68] border border-[#DCD8CD]">
                                                Belum Dinilai
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Aksi Buka Halaman Pengumpulan --}}
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="{{ route('submissions.show', $sub->id) }}"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md text-xs font-bold transition-colors whitespace-nowrap
                                                  {{ ($role === 'dosen' || $role === 'admin') && !$sub->grade
                                                      ? 'bg-[#16324F] hover:bg-[#0E2338] text-white'
                                                      : 'bg-[#EFECE4] hover:bg-[#E4E0D4] text-[#16324F] border border-[#DCD8CD]' }}">
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">
                                                {{ ($role === 'dosen' || $role === 'admin') && !$sub->grade ? 'rate_review' : 'visibility' }}
                                            </span>
                                            @if ($role === 'mahasiswa')
                                                Lihat Lembar Pengumpulan
                                            @elseif ($sub->grade)
                                                Lihat / Edit Nilai
                                            @else
                                                Buka &amp; Nilai
                                            @endif
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                @if ($submissions->hasPages())
                    <div class="px-6 py-4 border-t border-[#E4E1D8] bg-[#FAF9F6]">
                        {{ $submissions->links() }}
                    </div>
                @endif
            @endif
        </div>

    </div>

</x-layout>
