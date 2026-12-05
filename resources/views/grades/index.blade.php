<x-layout title="Rekap Nilai Perkuliahan">

    <div class="space-y-6">

        {{-- Header Halaman --}}
        <header class="border-b border-[#DCD8CD] pb-5 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-1.5 text-xs text-[#6B7280] font-semibold uppercase tracking-wider mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#16324F] transition-colors">Dashboard</a>
                    <span>/</span>
                    <span class="text-[#16324F]">Rekap Nilai</span>
                </nav>
                <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-[#181A1F] tracking-tight">
                    Buku Rekap Nilai
                </h1>
                <p class="text-xs sm:text-sm text-[#555C68] mt-1">
                    @if ($role === 'dosen')
                        Matriks rekapitulasi penilaian tugas mahasiswa per mata kuliah yang Anda ampu.
                    @elseif ($role === 'mahasiswa')
                        Rekapitulasi perolehan nilai dan catatan evaluasi dosen pada mata kuliah yang Anda ikuti.
                    @else
                        Ringkasan seluruh data penilaian akademik tingkat program studi.
                    @endif
                </p>
            </div>

            {{-- Filter Mata Kuliah --}}
            @if ($courses->isNotEmpty())
                <form method="GET" action="{{ route('grades.index') }}" class="flex items-center gap-2 self-start md:self-auto w-full md:w-auto min-w-0">
                    <label for="course_filter" class="text-xs font-bold text-[#555C68] whitespace-nowrap hidden sm:inline">
                        Pilih Kelas:
                    </label>
                    <div class="relative flex-1 md:flex-initial min-w-0">
                        <select id="course_filter" name="course_id" onchange="this.form.submit()"
                                class="w-full md:max-w-xs truncate pl-3.5 pr-8 py-2.5 rounded-md text-xs font-semibold bg-white hover:bg-[#FAF9F6] text-[#181A1F] border border-[#DCD8CD] focus:ring-1 focus:ring-[#16324F] focus:border-[#16324F] focus:outline-none transition-colors appearance-none cursor-pointer">
                            <option value="">Semua Mata Kuliah ({{ $courses->count() }})</option>
                            @foreach ($courses as $c)
                                <option value="{{ $c->id }}" {{ (string) $selectedCourseId === (string) $c->id ? 'selected' : '' }}>
                                    {{ $c->code }} — {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[#6B7280] text-[18px]" aria-hidden="true">
                            expand_more
                        </span>
                    </div>
                    @if ($selectedCourseId)
                        <a href="{{ route('grades.index') }}" class="p-2.5 rounded-md bg-white hover:bg-[#EFECE4] border border-[#DCD8CD] text-[#555C68] transition-colors shrink-0" title="Atur Ulang Filter">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                        </a>
                    @endif
                </form>
            @endif
        </header>

        {{-- Konten Rekap Nilai --}}
        @if ($courses->isEmpty())
            {{-- State Kosong --}}
            <div class="p-12 sm:p-16 text-center bg-white rounded-lg border border-[#E4E1D8] space-y-3">
                <span class="material-symbols-outlined text-4xl text-[#9CA3AF] inline-block" aria-hidden="true">grading</span>
                <h3 class="font-editorial text-lg font-bold text-[#181A1F]">
                    Belum Ada Data Perkuliahan
                </h3>
                <p class="text-xs text-[#555C68] max-w-sm mx-auto">
                    {{ $selectedCourseId ? 'Mata kuliah yang dipilih tidak ditemukan atau belum memiliki data penilaian.' : 'Tidak ada mata kuliah atau tugas yang terhubung dengan akun Anda saat ini.' }}
                </p>
                <div class="pt-2">
                    @if ($selectedCourseId)
                        <a href="{{ route('grades.index') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] border border-[#DCD8CD] text-[#181A1F] font-semibold text-xs transition-colors">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
                            Tampilkan Semua Mata Kuliah
                        </a>
                    @else
                        <a href="{{ route('mata-kuliah.index') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">menu_book</span>
                            Lihat Daftar Mata Kuliah
                        </a>
                    @endif
                </div>
            </div>
        @else

            {{-- ============================================================== --}}
            {{-- A. TAMPILAN DOSEN & ADMINISTRATOR (MATRIKS NILAI KELAS)       --}}
            {{-- ============================================================== --}}
            @if ($role !== 'mahasiswa')
                <div class="space-y-8">
                    @foreach ($courses as $course)
                        @php
                            $assignments = $course->assignments;
                            $students = $course->students ?? collect();
                        @endphp

                        <div class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                            {{-- Header Kartu Kelas --}}
                            <div class="px-6 py-4 bg-[#FAF9F6] border-b border-[#E4E1D8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="px-2.5 py-0.5 rounded bg-[#16324F] text-white font-mono font-bold text-xs shrink-0">
                                        {{ $course->code }}
                                    </span>
                                    <div class="min-w-0">
                                        <h2 class="font-editorial text-lg font-bold text-[#181A1F] leading-tight break-words">
                                            {{ $course->name }}
                                        </h2>
                                        <p class="text-xs text-[#555C68] mt-0.5 tabular-nums">
                                            {{ $course->sks }} SKS &bull; {{ $students->count() }} Mahasiswa Terdaftar &bull; {{ $assignments->count() }} Tugas
                                        </p>
                                    </div>
                                </div>

                                <a href="{{ route('mata-kuliah.show', $course) }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#16324F] hover:bg-[#EFECE4] bg-white px-3 py-1.5 rounded-md border border-[#DCD8CD] transition-colors shrink-0 self-start sm:self-auto">
                                    <span>Buka Kelas</span>
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>

                            {{-- Tabel Matriks Rekapitulasi --}}
                            @if ($assignments->isEmpty())
                                <div class="p-10 text-center space-y-2">
                                    <span class="material-symbols-outlined text-3xl text-[#9CA3AF]" aria-hidden="true">assignment</span>
                                    <p class="font-editorial text-base font-bold text-[#181A1F]">Belum ada tugas pada mata kuliah ini</p>
                                    <p class="text-xs text-[#555C68]">Tambahkan tugas di halaman mata kuliah untuk mulai merekap nilai mahasiswa.</p>
                                </div>
                            @elseif ($students->isEmpty())
                                <div class="p-10 text-center space-y-2">
                                    <span class="material-symbols-outlined text-3xl text-[#9CA3AF]" aria-hidden="true">group_off</span>
                                    <p class="font-editorial text-base font-bold text-[#181A1F]">Belum ada mahasiswa terdaftar</p>
                                    <p class="text-xs text-[#555C68]">Daftarkan peserta kelas terlebih dahulu untuk menampilkan matriks nilai.</p>
                                </div>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse text-xs">
                                        <thead>
                                            <tr class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-[#555C68] font-bold uppercase tracking-wider text-[11px]">
                                                <th class="py-3 px-4 w-12 text-center">No</th>
                                                <th class="py-3 px-4 min-w-[120px]">NIM</th>
                                                <th class="py-3 px-4 min-w-[180px]">Nama Mahasiswa</th>
                                                @foreach ($assignments as $assignment)
                                                    <th class="py-3 px-4 text-center min-w-[110px]" title="{{ $assignment->title }}">
                                                        <div class="truncate max-w-[120px] mx-auto font-bold text-[#181A1F]">
                                                            {{ $assignment->title }}
                                                        </div>
                                                        <span class="text-[10px] font-normal text-[#6B7280] block lowercase tabular-nums">
                                                            (Maks: {{ $assignment->max_score ?? 100 }})
                                                        </span>
                                                    </th>
                                                @endforeach
                                                <th class="py-3 px-4 text-center min-w-[100px] bg-[#EFECE4] text-[#16324F] font-bold border-l border-[#DCD8CD]">
                                                    Rata-Rata
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#EFECE4] text-[#181A1F]">
                                            @foreach ($students as $idx => $student)
                                                @php
                                                    $studentScores = [];
                                                @endphp
                                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                                    <td class="py-3 px-4 text-center text-[#6B7280] font-medium tabular-nums">
                                                        {{ $idx + 1 }}
                                                    </td>
                                                    <td class="py-3 px-4 font-mono font-medium text-[#555C68]">
                                                        {{ $student->nim_nip ?? '-' }}
                                                    </td>
                                                    <td class="py-3 px-4 font-bold text-[#181A1F]">
                                                        {{ $student->name }}
                                                    </td>

                                                    {{-- Nilai per Tugas --}}
                                                    @foreach ($assignments as $assignment)
                                                        @php
                                                            // O(1) key lookup hasil keyBy('user_id') dari GradeController
                                                            $sub = $assignment->submissions instanceof \Illuminate\Support\Collection && $assignment->submissions->has($student->id)
                                                                ? $assignment->submissions->get($student->id)
                                                                : $assignment->submissions->firstWhere('user_id', $student->id);
                                                            $grade = $sub?->grade;
                                                            if ($grade && !is_null($grade->score)) {
                                                                $studentScores[] = (float) $grade->score;
                                                            }
                                                        @endphp
                                                        <td class="py-3 px-4 text-center tabular-nums">
                                                            @if ($grade && !is_null($grade->score))
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded font-bold text-xs {{ $grade->score >= 80 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($grade->score >= 60 ? 'bg-amber-50 text-[#9A5B13] border border-amber-200' : 'bg-rose-50 text-[#991B1B] border border-rose-200') }}">
                                                                    {{ number_format($grade->score, 0) }}
                                                                </span>
                                                            @elseif ($sub)
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD]" title="Menunggu Penilaian">
                                                                    Terkirim
                                                                </span>
                                                            @else
                                                                <span class="text-[#9CA3AF] font-mono text-xs" title="Belum Mengumpulkan">
                                                                    &mdash;
                                                                </span>
                                                            @endif
                                                        </td>
                                                    @endforeach

                                                    {{-- Kolom Rata-Rata Nilai --}}
                                                    @php
                                                        $avg = count($studentScores) > 0 ? array_sum($studentScores) / count($studentScores) : null;
                                                    @endphp
                                                    <td class="py-3 px-4 text-center bg-[#FAF9F6] border-l border-[#EFECE4] font-bold tabular-nums">
                                                        @if (!is_null($avg))
                                                            <span class="text-xs font-bold {{ $avg >= 80 ? 'text-emerald-800' : ($avg >= 60 ? 'text-[#9A5B13]' : 'text-[#991B1B]') }}">
                                                                {{ number_format($avg, 1) }}
                                                            </span>
                                                        @else
                                                            <span class="text-[#9CA3AF] font-normal text-xs">&mdash;</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

            {{-- ============================================================== --}}
            {{-- B. TAMPILAN MAHASISWA (REKAP EVALUASI & FEEDBACK PRIBADI)       --}}
            {{-- ============================================================== --}}
            @else
                <div class="space-y-6">
                    @foreach ($courses as $course)
                        @php
                            $assignments = $course->assignments;
                            $gradedCount = 0;
                            $totalScore = 0;
                        @endphp

                        <div class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                            {{-- Header Mata Kuliah --}}
                            <div class="px-6 py-4 bg-[#FAF9F6] border-b border-[#E4E1D8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="px-2.5 py-0.5 rounded bg-[#16324F] text-white font-mono font-bold text-xs shrink-0">
                                        {{ $course->code }}
                                    </span>
                                    <div class="min-w-0">
                                        <h2 class="font-editorial text-lg font-bold text-[#181A1F] leading-tight break-words">
                                            {{ $course->name }}
                                        </h2>
                                        <p class="text-xs text-[#555C68] mt-0.5 break-words">
                                            Dosen Pengampu: {{ $course->lecturer?->name ?? 'Dosen Pengampu' }}
                                        </p>
                                    </div>
                                </div>

                                <a href="{{ route('mata-kuliah.show', $course) }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#16324F] hover:bg-[#EFECE4] bg-white px-3 py-1.5 rounded-md border border-[#DCD8CD] transition-colors shrink-0 self-start sm:self-auto">
                                    <span>Detail Kelas</span>
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>

                            {{-- Daftar Tugas & Nilai Mahasiswa --}}
                            @if ($assignments->isEmpty())
                                <div class="p-10 text-center space-y-2">
                                    <span class="material-symbols-outlined text-3xl text-[#9CA3AF]" aria-hidden="true">assignment</span>
                                    <p class="font-editorial text-base font-bold text-[#181A1F]">Belum ada tugas perkuliahan</p>
                                    <p class="text-xs text-[#555C68]">Dosen pengampu belum menerbitkan tugas untuk mata kuliah ini.</p>
                                </div>
                            @else
                                <div class="divide-y divide-[#EFECE4]">
                                    @foreach ($assignments as $assignment)
                                        @php
                                            $sub = $assignment->submissions->first(); // Sudah di-filter khusus milik mahasiswa login di controller
                                            $grade = $sub?->grade;
                                            if ($grade && !is_null($grade->score)) {
                                                $gradedCount++;
                                                $totalScore += $grade->score;
                                            }
                                        @endphp

                                        <div class="p-5 sm:p-6 hover:bg-[#FAF9F6] transition-colors flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                            <div class="space-y-1.5 max-w-xl min-w-0 flex-1">
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <h3 class="text-sm font-bold text-[#181A1F] break-words">
                                                        {{ $assignment->title }}
                                                    </h3>
                                                    @if ($grade && !is_null($grade->score))
                                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                            Dinilai
                                                        </span>
                                                    @elseif ($sub)
                                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD]">
                                                            Terkumpul
                                                        </span>
                                                    @else
                                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-[#9A5B13] border border-amber-200">
                                                            Belum Kumpul
                                                        </span>
                                                    @endif
                                                </div>

                                                <p class="text-xs text-[#555C68] flex items-center gap-1.5">
                                                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">event</span>
                                                    Tenggat: {{ $assignment->due_at ? \Carbon\Carbon::parse($assignment->due_at)->translatedFormat('d M Y, H:i') : '-' }}
                                                </p>

                                                {{-- Umpan Balik Dosen --}}
                                                @if ($grade && !empty($grade->feedback))
                                                    <div class="mt-2.5 p-3.5 rounded-r-md bg-[#FAF9F6] border border-[#E4E1D8] border-l-4 border-l-[#16324F] text-xs text-[#181A1F]">
                                                        <span class="font-bold flex items-center gap-1 text-[11px] text-[#16324F] mb-1">
                                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">rate_review</span>
                                                            Catatan Evaluasi Dosen:
                                                        </span>
                                                        <p class="italic text-[#555C68] break-words">
                                                            "{{ $grade->feedback }}"
                                                        </p>
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- Skor Nilai & Link Tugas --}}
                                            <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-start gap-2 shrink-0">
                                                @if ($grade && !is_null($grade->score))
                                                    <div class="text-right tabular-nums">
                                                        <div class="font-editorial text-2xl font-bold {{ $grade->score >= 80 ? 'text-emerald-800' : ($grade->score >= 60 ? 'text-[#9A5B13]' : 'text-[#991B1B]') }}">
                                                            {{ number_format($grade->score, 0) }}
                                                            <span class="font-sans text-xs font-semibold text-[#6B7280]">/ {{ $assignment->max_score ?? 100 }}</span>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-xs font-semibold text-[#6B7280] italic">
                                                        Belum ada nilai
                                                    </span>
                                                @endif

                                                <a href="{{ route('tugas.show', $assignment) }}"
                                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-xs font-semibold bg-[#EFECE4] hover:bg-[#E4E0D4] border border-[#DCD8CD] text-[#16324F] transition-colors">
                                                    <span>Lihat Tugas</span>
                                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Footer Kartu Mahasiswa: Rata-Rata Mata Kuliah --}}
                                @if ($gradedCount > 0)
                                    @php
                                        $finalAvg = $totalScore / $gradedCount;
                                    @endphp
                                    <div class="px-6 py-4 bg-[#FAF9F6] border-t border-[#E4E1D8] flex items-center justify-between text-xs">
                                        <span class="font-semibold text-[#555C68]">
                                            Rata-Rata Nilai Tugas ({{ $gradedCount }} Tugas Dinilai):
                                        </span>
                                        <span class="font-editorial text-lg font-bold tabular-nums {{ $finalAvg >= 80 ? 'text-emerald-800' : ($finalAvg >= 60 ? 'text-[#9A5B13]' : 'text-[#991B1B]') }}">
                                            {{ number_format($finalAvg, 1) }}
                                        </span>
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

        @endif

    </div>

</x-layout>
