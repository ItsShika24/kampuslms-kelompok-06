<x-layout title="{{ $assignment->title }}">

    @php
        $currentUser = auth()->user();
        $role = $currentUser?->role ?? (app()->environment(['local', 'testing']) ? session('demo_role', 'mahasiswa') : 'mahasiswa');
        $isPast = $assignment->due_at && now()->isAfter($assignment->due_at);
        $isClosed = $assignment->status === 'closed';

        $badgeClass = match (true) {
            $assignment->status === 'draft' => 'bg-[#EFECE4] text-[#555C68] border-[#DCD8CD]',
            $isClosed => 'bg-rose-50 text-[#991B1B] border-rose-200',
            $isPast => 'bg-amber-50 text-[#9A5B13] border-amber-200',
            default => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        };

        $badgeText = match (true) {
            $assignment->status === 'draft' => 'DRAFT',
            $isClosed => 'DITUTUP',
            $isPast => 'LEWAT TENGGAT',
            default => 'AKTIF',
        };
    @endphp

    <div class="space-y-6">

        {{-- Breadcrumb --}}
        <div>
            <a href="{{ route('mata-kuliah.show', ['course' => $assignment->course_id, 'tab' => 'tugas']) }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#555C68] hover:text-[#16324F] transition-colors break-words max-w-full">
                <span class="material-symbols-outlined text-[16px] shrink-0" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Mata Kuliah: {{ $assignment->course->name }}</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Kolom kiri: Detail Tugas --}}
            <div class="lg:col-span-2 space-y-6 min-w-0">

                <div class="bg-white rounded-lg border border-[#E4E1D8] border-t-4 border-t-[#16324F] p-6 sm:p-8 space-y-5">

                    <div class="space-y-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded text-[11px] font-bold border {{ $badgeClass }}">
                                {{ $badgeText }}
                            </span>
                            <span class="text-xs font-bold text-[#555C68] bg-[#EFECE4] px-2.5 py-0.5 rounded tabular-nums">
                                Maks. {{ number_format($assignment->max_score, 0) }} Poin
                            </span>
                            @if ($assignment->allow_late)
                                <span class="text-xs font-semibold text-[#9A5B13] bg-amber-50 px-2.5 py-0.5 rounded border border-amber-200">
                                    Toleransi Terlambat
                                </span>
                            @endif
                        </div>

                        <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-[#181A1F] tracking-tight break-words">
                            {{ $assignment->title }}
                        </h1>
                    </div>

                    {{-- Banner Notifikasi Status Pengumpulan Mahasiswa --}}
                    @if ($role === 'mahasiswa' && $submission)
                        <div class="p-4 sm:p-5 rounded-lg bg-emerald-50/70 border border-emerald-200">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-start sm:items-center gap-3">
                                    <span class="material-symbols-outlined text-2xl text-emerald-700 shrink-0" aria-hidden="true">check_circle</span>
                                    <div>
                                        <p class="text-sm font-bold text-emerald-950">
                                            Anda telah mengumpulkan tugas ini
                                        </p>
                                        <p class="text-xs text-emerald-800 mt-0.5">
                                            Dikirim pada {{ $submission->submitted_at?->translatedFormat('d M Y, H:i') ?? '-' }} WIB
                                        </p>
                                    </div>
                                </div>

                                <a href="{{ route('submissions.show', $submission->id) }}"
                                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[38px] rounded-md bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">visibility</span>
                                    Buka Lembar Pengumpulan
                                </a>
                            </div>
                        </div>

                    @elseif (in_array($role, ['dosen', 'admin']) && $allSubmissions->isNotEmpty())
                        <div class="p-4 sm:p-5 rounded-lg bg-[#FAF9F6] border border-[#DCD8CD]">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-start sm:items-center gap-3">
                                    <span class="material-symbols-outlined text-2xl text-[#16324F] shrink-0" aria-hidden="true">rate_review</span>
                                    <div>
                                        <p class="text-sm font-bold text-[#181A1F] tabular-nums">
                                            {{ $allSubmissions->count() }} Berkas Pengumpulan Mahasiswa
                                        </p>
                                        <p class="text-xs text-[#555C68] mt-0.5 tabular-nums">
                                            {{ $gradedCount ?? $allSubmissions->whereNotNull('grade')->count() }} telah dinilai &bull;
                                            {{ $ungradedCount ?? ($allSubmissions->count() - $allSubmissions->whereNotNull('grade')->count()) }} menunggu penilaian
                                        </p>
                                    </div>
                                </div>

                                <a href="#daftar-submission"
                                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[38px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_downward</span>
                                    Periksa &amp; Nilai
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- Kotak Info Tugas (Ledger Strip) --}}
                    <div class="bg-[#F7F6F2] rounded-md border border-[#DCD8CD] grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[#DCD8CD]">
                        <div class="p-4 min-w-0">
                            <span class="text-[11px] font-bold text-[#6B7280] uppercase tracking-wider">Mata Kuliah</span>
                            <p class="font-bold text-[#181A1F] text-xs mt-1 truncate" title="{{ $assignment->course->name }}">
                                {{ $assignment->course->name }}
                            </p>
                            <p class="text-[11px] text-[#555C68] font-mono mt-0.5">
                                {{ $assignment->course->code }}
                            </p>
                        </div>

                        <div class="p-4 min-w-0">
                            <span class="text-[11px] font-bold text-[#6B7280] uppercase tracking-wider">Batas Waktu</span>
                            <p class="font-bold {{ $isPast ? 'text-[#9A5B13]' : 'text-[#181A1F]' }} text-xs mt-1">
                                {{ $assignment->due_at?->translatedFormat('d M Y') ?? '-' }}
                            </p>
                            <p class="text-[11px] text-[#555C68] mt-0.5 tabular-nums">
                                Pukul {{ $assignment->due_at?->format('H:i') ?? '-' }} WIB
                            </p>
                        </div>

                        <div class="p-4 min-w-0">
                            <span class="text-[11px] font-bold text-[#6B7280] uppercase tracking-wider">Nilai Maksimal</span>
                            <p class="font-editorial font-bold text-[#16324F] text-xl mt-0.5 tabular-nums">
                                {{ number_format($assignment->max_score, 0) }} Poin
                            </p>
                            <p class="text-[11px] text-[#6B7280]">Skor skala penuh</p>
                        </div>
                    </div>

                    {{-- Instruksi Tugas --}}
                    @if ($assignment->instructions)
                        <div class="space-y-2 pt-2">
                            <h2 class="text-xs font-bold text-[#555C68] uppercase tracking-wider">
                                Petunjuk &amp; Instruksi Pengerjaan
                            </h2>
                            <div class="text-[#181A1F] bg-[#FAF9F6] border border-[#E4E1D8] rounded-md p-5 text-sm leading-relaxed whitespace-pre-line break-words">
                                {{ $assignment->instructions }}
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            {{-- Kolom kanan: Lembar Pengumpulan Mahasiswa --}}
            <div class="space-y-6 min-w-0">

                @if ($role === 'mahasiswa')

                    {{-- Ringkasan Pengumpulan Sebelumnya --}}
                    @if ($submission)
                        <div class="bg-white border border-[#E4E1D8] rounded-lg p-6 space-y-4">
                            <div class="flex items-center gap-2 border-b border-[#EFECE4] pb-3">
                                <span class="material-symbols-outlined text-emerald-700" aria-hidden="true">check_circle</span>
                                <h2 class="font-editorial font-bold text-[#181A1F] text-base">
                                    Berkas Pengumpulan Anda
                                </h2>
                            </div>

                            <div class="space-y-3 text-xs">
                                <div>
                                    <span class="text-[#6B7280] uppercase tracking-wider font-bold">Nama Berkas</span>
                                    <p class="font-bold text-[#181A1F] break-all mt-0.5">
                                        {{ $submission->original_name ?? ($submission->file_path ? basename($submission->file_path) : 'Tidak ada berkas') }}
                                    </p>
                                </div>

                                <div>
                                    <span class="text-[#6B7280] uppercase tracking-wider font-bold">Waktu Dikirim</span>
                                    <p class="text-[#181A1F] font-medium mt-0.5">
                                        {{ $submission->submitted_at?->translatedFormat('d M Y, H:i') ?? '-' }} WIB
                                    </p>
                                </div>

                                <div>
                                    <span class="text-[#6B7280] uppercase tracking-wider font-bold">Ketepatan Pengumpulan</span>
                                    <div class="mt-1">
                                        @if ($submission->is_late)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded bg-amber-50 text-[#9A5B13] border border-amber-200 font-bold">
                                                Terlambat
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold">
                                                Tepat Waktu
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if ($submission->grade)
                                    <div class="pt-3 border-t border-[#EFECE4]">
                                        <span class="text-[#6B7280] uppercase tracking-wider font-bold">Perolehan Nilai</span>
                                        <div class="font-editorial text-3xl font-bold text-emerald-800 mt-1 tabular-nums">
                                            {{ number_format($submission->grade->score, 1) }}
                                            <span class="text-xs font-sans font-normal text-[#6B7280]">
                                                / {{ number_format($assignment->max_score, 0) }}
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @if ($submission->file_path)
                                <a href="{{ route('submissions.download', $submission) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 min-h-[40px] rounded-md bg-[#16324F] text-white font-bold text-xs hover:bg-[#0E2338] transition-colors">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>
                                    Unduh Berkas Saya
                                </a>
                            @endif

                            <a href="{{ route('submissions.show', $submission->id) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 min-h-[40px] rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] border border-[#DCD8CD] text-[#181A1F] font-semibold text-xs transition-colors">
                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">visibility</span>
                                Lihat Detail Penilaian
                            </a>
                        </div>
                    @endif

                    {{-- Form Pengumpulan atau Revisi Tugas --}}
                    @if (!$submission || !$submission->grade)
                        <div class="bg-white rounded-lg border border-[#E4E1D8] p-6 space-y-4">
                            <div>
                                <h2 class="font-editorial font-bold text-[#181A1F] text-lg">
                                    {{ $submission ? 'Perbarui Jawaban Tugas' : 'Form Pengumpulan Tugas' }}
                                </h2>
                                <p class="text-xs text-[#555C68] mt-0.5">
                                    Unggah berkas tugas Anda dan berikan catatan bila diperlukan.
                                </p>
                            </div>

                            @if (($isClosed || $isPast) && !$assignment->allow_late)
                                <div class="p-4 bg-rose-50 border border-rose-200 text-[#991B1B] rounded-md text-xs font-medium">
                                    Tugas ini sudah ditutup atau melewati batas tenggat waktu dan tidak mengizinkan pengumpulan susulan.
                                </div>
                            @else
                                <form action="{{ route('tugas.submit', $assignment->id) }}"
                                      method="POST"
                                      enctype="multipart/form-data"
                                      class="space-y-4">
                                    @csrf

                                    <div>
                                        <label for="file" class="block text-xs font-bold text-[#555C68] uppercase tracking-wider mb-1.5">
                                            Berkas Tugas <span class="text-[#991B1B]">*</span>
                                        </label>

                                        <div class="p-4 rounded-md border border-dashed border-[#16324F]/40 bg-[#FAF9F6] hover:bg-[#F7F6F2] transition-colors">
                                            <input
                                                type="file"
                                                id="file"
                                                name="file"
                                                {{ $submission ? '' : 'required' }}
                                                accept=".pdf,.doc,.docx,.zip"
                                                class="block w-full text-xs text-[#555C68] file:mr-3 file:py-2 file:px-3 file:rounded-md file:border-0 file:bg-[#16324F] file:text-white file:font-semibold hover:file:bg-[#0E2338] file:cursor-pointer"
                                            >
                                            <p class="mt-2 text-[11px] text-[#555C68] break-words">
                                                Format yang didukung: PDF, DOC, DOCX, ZIP (Maksimal 10 MB)
                                                @if ($submission)
                                                    &bull; <span class="text-[#16324F] font-semibold break-all">Kosongkan jika ingin mempertahankan berkas sebelumnya ({{ $submission->original_name ?? basename($submission->file_path) }}).</span>
                                                @endif
                                            </p>
                                        </div>

                                        @error('file')
                                            <p class="text-xs text-[#991B1B] mt-1 font-semibold">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="note" class="block text-xs font-bold text-[#555C68] uppercase tracking-wider mb-1.5">
                                            Catatan / Tautan Tambahan
                                        </label>

                                        <textarea
                                            id="note"
                                            name="note"
                                            rows="4"
                                            placeholder="Tuliskan catatan pengerjaan, tautan GitHub/Google Drive, atau pesan ke dosen..."
                                            class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-3 text-xs text-[#181A1F] focus:ring-1 focus:ring-[#16324F] focus:border-[#16324F] focus:outline-none resize-none"
                                        >{{ old('note', $submission?->note) }}</textarea>

                                        @error('note')
                                            <p class="text-xs text-[#991B1B] mt-1 font-semibold">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    @if ($isPast && $assignment->allow_late)
                                        <div class="flex items-center gap-2 text-xs text-[#9A5B13] bg-amber-50 border border-amber-200 rounded-md px-3 py-2 font-medium">
                                            <span class="material-symbols-outlined text-[15px] text-[#9A5B13]" aria-hidden="true">warning</span>
                                            Tenggat telah lewat. Pengumpulan akan dicatat <strong>Terlambat</strong>.
                                        </div>
                                    @endif

                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">send</span>
                                        {{ $submission ? 'Perbarui Pengumpulan' : 'Kirim Jawaban Tugas' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif

                @else
                    {{-- Side card untuk Dosen / Admin --}}
                    <div class="bg-white border border-[#E4E1D8] rounded-lg p-6 space-y-4">
                        <span class="text-xs font-bold text-[#6B7280] uppercase tracking-wider">Rekap Pengumpulan</span>
                        <div class="flex items-baseline gap-2">
                            <span class="font-editorial text-4xl font-bold text-[#181A1F] tracking-tight tabular-nums">{{ $allSubmissions->count() }}</span>
                            <span class="text-xs font-semibold text-[#555C68]">mahasiswa mengumpulkan</span>
                        </div>
                        <div class="flex items-center justify-between text-xs pt-3 border-t border-[#EFECE4]">
                            <span class="text-[#555C68] font-medium">Belum Mengumpulkan</span>
                            <span class="px-2.5 py-0.5 rounded font-bold tabular-nums {{ $unsubmittedStudents->isNotEmpty() ? 'bg-rose-50 text-[#991B1B] border border-rose-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                                {{ $unsubmittedStudents->count() }} mahasiswa
                            </span>
                        </div>
                        <a href="#daftar-submission"
                           class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[42px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">rate_review</span>
                            Buka Daftar Nilai
                        </a>
                    </div>
                @endif

            </div>
        </div>

        {{-- Daftar Pengumpulan untuk Dosen dan Admin --}}
        @if (in_array($role, ['dosen', 'admin']))
            <div id="daftar-submission" class="mt-8 bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E1D8] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="font-editorial text-lg font-bold text-[#181A1F] flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#16324F]" aria-hidden="true">assignment_turned_in</span>
                            Daftar Pengumpulan Mahasiswa
                        </h2>
                        <p class="text-xs text-[#555C68] mt-0.5">
                            Terdapat {{ $allSubmissions->count() }} pengumpulan tugas dari mahasiswa terdaftar.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="px-3 py-1 rounded bg-emerald-50 text-emerald-800 font-bold border border-emerald-200 tabular-nums">
                            Sudah Dinilai: {{ $gradedCount ?? $allSubmissions->whereNotNull('grade')->count() }}
                        </span>
                        <span class="px-3 py-1 rounded bg-amber-50 text-[#9A5B13] font-bold border border-amber-200 tabular-nums">
                            Belum Dinilai: {{ $ungradedCount ?? ($allSubmissions->count() - $allSubmissions->whereNotNull('grade')->count()) }}
                        </span>
                    </div>
                </div>

                @if ($allSubmissions->isEmpty())
                    <div class="px-6 py-12 text-center">
                        <span class="material-symbols-outlined text-4xl text-[#9CA3AF] mb-2 inline-block" aria-hidden="true">inbox</span>
                        <p class="font-editorial text-base font-bold text-[#181A1F]">Belum ada pengumpulan mahasiswa</p>
                        <p class="text-xs text-[#555C68] mt-0.5">Mahasiswa belum mengumpulkan berkas tugas pada penugasan ini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-[11px] font-bold text-[#555C68] uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-3">#</th>
                                    <th class="px-6 py-3">Mahasiswa</th>
                                    <th class="px-6 py-3">Waktu Kumpul</th>
                                    <th class="px-6 py-3 text-center">Status</th>
                                    <th class="px-6 py-3 text-center">Nilai</th>
                                    <th class="px-6 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EFECE4]">
                                @foreach ($allSubmissions as $index => $sub)
                                    <tr class="hover:bg-[#FAF9F6] transition-colors">
                                        <td class="px-6 py-4 text-xs font-medium text-[#6B7280] tabular-nums">
                                            {{ $index + 1 }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-[#181A1F] break-words max-w-xs">
                                                {{ $sub->student->name ?? 'Mahasiswa' }}
                                            </p>
                                            <p class="text-xs text-[#6B7280] font-mono mt-0.5 break-all">
                                                {{ $sub->student->nim_nip ?? '-' }} &bull; {{ $sub->student->email ?? '-' }}
                                            </p>
                                        </td>
                                        <td class="px-6 py-4 text-xs text-[#555C68] font-medium whitespace-nowrap">
                                            {{ $sub->submitted_at?->translatedFormat('d M Y, H:i') ?? '-' }} WIB
                                        </td>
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
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            @if ($sub->grade)
                                                <div class="inline-flex items-baseline gap-1 px-2.5 py-1 rounded bg-emerald-50 text-emerald-800 font-bold text-xs border border-emerald-200 tabular-nums">
                                                    {{ $sub->grade->score }}
                                                    <span class="text-[10px] font-normal text-emerald-700">/ {{ $assignment->max_score }}</span>
                                                </div>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-semibold bg-[#EFECE4] text-[#555C68]">
                                                    Belum Dinilai
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                @if ($sub->file_path)
                                                    <a href="{{ route('submissions.download', $sub) }}"
                                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] border border-[#DCD8CD] text-[#181A1F] font-semibold text-xs transition-colors whitespace-nowrap">
                                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">download</span>
                                                        Unduh
                                                    </a>
                                                @endif

                                                <a href="{{ route('submissions.show', $sub->id) }}"
                                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-md {{ $sub->grade ? 'bg-[#EFECE4] hover:bg-[#E4E0D4] text-[#16324F] border border-[#DCD8CD]' : 'bg-[#16324F] hover:bg-[#0E2338] text-white' }} font-bold text-xs transition-colors whitespace-nowrap">
                                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">
                                                        {{ $sub->grade ? 'visibility' : 'rate_review' }}
                                                    </span>
                                                    {{ $sub->grade ? 'Lihat / Edit' : 'Buka & Nilai' }}
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Daftar Mahasiswa yang Belum Mengumpulkan --}}
            <div id="belum-mengumpulkan" class="mt-6 bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E1D8] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="font-editorial text-lg font-bold text-[#181A1F] flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#991B1B]" aria-hidden="true">person_alert</span>
                            Belum Mengumpulkan
                        </h2>
                        <p class="text-xs text-[#555C68] mt-0.5">
                            Daftar mahasiswa terdaftar pada mata kuliah ini yang belum mengirimkan berkas tugas.
                        </p>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded text-xs font-bold tabular-nums self-start sm:self-auto {{ $unsubmittedStudents->isNotEmpty() ? 'bg-rose-50 text-[#991B1B] border border-rose-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                        {{ $unsubmittedStudents->count() }} Mahasiswa
                    </span>
                </div>

                @if ($unsubmittedStudents->isEmpty())
                    <div class="px-6 py-12 text-center">
                        <span class="material-symbols-outlined text-4xl text-emerald-700 mb-2 inline-block" aria-hidden="true">task_alt</span>
                        <p class="font-editorial text-base font-bold text-[#181A1F]">Tidak ada mahasiswa yang tertunggak</p>
                        <p class="text-xs text-[#555C68] mt-1 max-w-sm mx-auto">
                            @if ($allSubmissions->isNotEmpty())
                                Seluruh mahasiswa terdaftar pada mata kuliah ini telah mengumpulkan tugas.
                            @else
                                Belum ada peserta kelas terdaftar atau seluruh peserta telah mengumpulkan tugas.
                            @endif
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-[11px] font-bold text-[#555C68] uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-3">#</th>
                                    <th class="px-6 py-3">Mahasiswa</th>
                                    <th class="px-6 py-3">NIM</th>
                                    <th class="px-6 py-3">Email</th>
                                    <th class="px-6 py-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EFECE4]">
                                @foreach ($unsubmittedStudents as $index => $student)
                                    <tr class="hover:bg-[#FAF9F6] transition-colors">
                                        <td class="px-6 py-4 text-xs font-medium text-[#6B7280] tabular-nums">
                                            {{ $index + 1 }}
                                        </td>
                                        <td class="px-6 py-4 font-bold text-[#181A1F] break-words max-w-xs">
                                            {{ $student->name }}
                                        </td>
                                        <td class="px-6 py-4 text-xs text-[#555C68] font-mono whitespace-nowrap">
                                            {{ $student->nim_nip ?? '—' }}
                                        </td>
                                        <td class="px-6 py-4 text-xs text-[#555C68] font-mono break-all">
                                            {{ $student->email }}
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-semibold bg-rose-50 text-[#991B1B] border border-rose-200">
                                                Belum Mengumpulkan
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif

    </div>

</x-layout>
