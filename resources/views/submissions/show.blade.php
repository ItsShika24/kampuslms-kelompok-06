<x-layout title="Detail Pengumpulan Tugas - EduKampus">

    <div class="max-w-4xl mx-auto space-y-6">

        {{-- Breadcrumb Navigation --}}
        <nav class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#6B7280]">
            <a href="{{ route('dashboard') }}" class="hover:text-[#16324F] transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">home</span>
                Dashboard
            </a>
            <span>/</span>
            <a href="{{ route('mata-kuliah.show', ['course' => $submission->assignment->course_id, 'tab' => 'tugas']) }}"
               class="hover:text-[#16324F] transition-colors">
                {{ $submission->assignment->course->name }}
            </a>
            <span>/</span>
            <a href="{{ route('tugas.show', $submission->assignment_id) }}"
               class="hover:text-[#16324F] transition-colors">
                {{ $submission->assignment->title }}
            </a>
            <span>/</span>
            <span class="text-[#181A1F] font-bold">
                Pengumpulan #{{ $submission->id }}
            </span>
        </nav>

        {{-- Kartu Detail Pengumpulan --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] border-t-4 border-t-[#16324F] p-6 sm:p-8 space-y-6">

            {{-- Header dan Status Nilai --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#EFECE4] pb-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        @if ($submission->is_late)
                            <span class="px-2.5 py-0.5 text-xs font-bold rounded bg-amber-50 text-[#9A5B13] border border-amber-200">
                                Terlambat
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 text-xs font-bold rounded bg-emerald-50 text-emerald-800 border border-emerald-200">
                                Tepat Waktu
                            </span>
                        @endif

                        <span class="text-xs font-mono text-[#555C68] bg-[#EFECE4] border border-[#DCD8CD] px-2.5 py-0.5 rounded tabular-nums">
                            ID: #{{ $submission->id }}
                        </span>
                    </div>

                    <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-[#181A1F] tracking-tight">
                        {{ $submission->assignment->title }}
                    </h1>

                    <p class="text-xs sm:text-sm text-[#555C68] mt-1">
                        Mata Kuliah:
                        <strong class="text-[#181A1F] font-semibold">
                            {{ $submission->assignment->course->name }}
                            ({{ $submission->assignment->course->code }})
                        </strong>
                    </p>
                </div>

                {{-- Status / Nilai --}}
                <div class="sm:text-right bg-[#FAF9F6] sm:bg-transparent p-4 sm:p-0 rounded-md border sm:border-0 border-[#E4E1D8]">
                    @if ($submission->grade)
                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-1">
                            <span class="text-[11px] font-bold text-[#6B7280] uppercase tracking-wider">Perolehan Nilai</span>
                            <div class="font-editorial text-3xl sm:text-4xl font-bold text-emerald-800 tracking-tight tabular-nums">
                                {{ $submission->grade->score }}
                                <span class="font-sans text-sm text-[#6B7280] font-semibold">
                                    / {{ $submission->assignment->max_score }}
                                </span>
                            </div>
                        </div>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-amber-50 border border-amber-200 text-[#9A5B13] text-xs font-bold">
                            Menunggu Penilaian Pengajar
                        </span>
                    @endif
                </div>
            </div>

            {{-- Informasi Mahasiswa dan Waktu --}}
            <div class="bg-[#F7F6F2] rounded-md border border-[#DCD8CD] grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-[#DCD8CD] text-sm">
                <div class="p-4">
                    <span class="text-[11px] text-[#6B7280] uppercase tracking-wider font-bold">
                        Mahasiswa Pengumpul
                    </span>
                    <p class="font-bold text-[#181A1F] mt-1 text-base">
                        {{ $submission->student->name ?? 'Mahasiswa' }}
                    </p>
                    <p class="text-[#555C68] text-xs mt-0.5 font-mono">
                        {{ $submission->student->nim_nip ?? '-' }} &bull; {{ $submission->student->email ?? '-' }}
                    </p>
                </div>

                <div class="p-4">
                    <span class="text-[11px] text-[#6B7280] uppercase tracking-wider font-bold">
                        Waktu Pengiriman
                    </span>
                    <p class="font-bold text-[#181A1F] mt-1 text-sm">
                        {{ $submission->submitted_at?->translatedFormat('d F Y, H:i') ?? '-' }} WIB
                    </p>
                    <p class="text-xs text-[#555C68] mt-0.5">
                        Tenggat Tugas:
                        <strong class="text-[#181A1F]">{{ $submission->assignment->due_at?->translatedFormat('d F Y, H:i') ?? '-' }} WIB</strong>
                    </p>
                </div>
            </div>

            {{-- Jawaban / Catatan Mahasiswa --}}
            <div class="space-y-2">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#555C68]">
                    Catatan / Jawaban Mahasiswa
                </h2>

                <div class="p-5 rounded-md bg-[#FAF9F6] border border-[#E4E1D8] text-[#181A1F] text-sm whitespace-pre-wrap leading-relaxed">
                    {{ $submission->note ?: '(Tidak ada catatan terlampir)' }}
                </div>
            </div>

            {{-- Berkas Lampiran & Tombol Unduh --}}
            @if ($submission->file_path)
                <div class="rounded-md border border-[#DCD8CD] bg-[#FAF9F6] p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="flex items-center justify-center shrink-0 w-10 h-10 rounded-md bg-[#16324F] text-white">
                                <span class="material-symbols-outlined text-xl" aria-hidden="true">
                                    description
                                </span>
                            </div>

                            <div class="min-w-0">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#16324F] bg-[#EFECE4] border border-[#DCD8CD] px-2 py-0.5 rounded">
                                    Berkas Jawaban Mahasiswa
                                </span>

                                <p class="text-sm font-bold text-[#181A1F] break-all mt-1">
                                    {{ $submission->original_name ?? basename($submission->file_path) }}
                                </p>

                                <p class="text-xs text-[#555C68] mt-0.5 font-medium tabular-nums">
                                    {{ $submission->formatted_file_size ?? ($submission->file_size !== null ? number_format($submission->file_size / 1024, 1) . ' KB' : 'Ukuran berkas') }}
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('submissions.download', $submission) }}"
                           class="inline-flex shrink-0 items-center justify-center gap-2 px-5 py-2.5 min-h-[42px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white text-xs font-bold transition-colors">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">download</span>
                            Unduh Berkas
                        </a>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-3 p-4 rounded-md border border-[#E4E1D8] bg-[#FAF9F6] text-[#555C68] text-xs">
                    <span class="material-symbols-outlined text-[#6B7280]" aria-hidden="true">attach_file</span>
                    <p>Tidak ada berkas yang dilampirkan pada pengumpulan tugas ini.</p>
                </div>
            @endif
        </div>

        {{-- Form Penilaian (Dosen & Admin) --}}
        @can('grade', $submission)
            <div class="bg-white rounded-lg border border-[#E4E1D8] p-6 sm:p-8 space-y-5">
                <div class="border-b border-[#EFECE4] pb-4">
                    <h2 class="font-editorial text-xl font-bold text-[#181A1F] flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#16324F]" aria-hidden="true">rate_review</span>
                        Formulir Penilaian Pengajar
                    </h2>
                    <p class="text-xs text-[#555C68] mt-0.5">
                        Berikan skor numerik dan evaluasi umpan balik kepada mahasiswa untuk pengumpulan ini.
                    </p>
                </div>

                <form action="{{ route('submissions.grade', $submission->id) }}"
                      method="POST"
                      class="space-y-4">
                    @csrf

                    <div>
                        <label for="score" class="block text-xs font-bold text-[#555C68] uppercase tracking-wider mb-1.5">
                            Skor Nilai (Maksimal: {{ $submission->assignment->max_score }})
                        </label>

                        <div class="relative w-full sm:w-48">
                            <input
                                type="number"
                                name="score"
                                id="score"
                                step="0.01"
                                min="0"
                                max="{{ $submission->assignment->max_score }}"
                                value="{{ old('score', optional($submission->grade)->score) }}"
                                class="w-full px-4 py-2.5 rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white text-[#181A1F] font-bold tabular-nums text-base focus:ring-1 focus:ring-[#16324F] focus:border-[#16324F] focus:outline-none"
                                placeholder="0 - 100"
                                required
                            >
                        </div>

                        @error('score')
                            <p class="text-xs text-[#991B1B] mt-1.5 font-semibold">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="feedback" class="block text-xs font-bold text-[#555C68] uppercase tracking-wider mb-1.5">
                            Catatan &amp; Umpan Balik (Feedback)
                        </label>

                        <textarea
                            name="feedback"
                            id="feedback"
                            rows="4"
                            placeholder="Tuliskan catatan evaluasi, kelebihan jawaban, atau saran perbaikan untuk mahasiswa..."
                            class="w-full px-4 py-3 rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white text-[#181A1F] text-sm focus:ring-1 focus:ring-[#16324F] focus:border-[#16324F] focus:outline-none"
                        >{{ old('feedback', optional($submission->grade)->feedback) }}</textarea>

                        @error('feedback')
                            <p class="text-xs text-[#991B1B] mt-1.5 font-semibold">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex justify-end pt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-2.5 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors"
                        >
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">save</span>
                            Simpan &amp; Publikasikan Nilai
                        </button>
                    </div>
                </form>
            </div>
        @elseif ($submission->grade && $submission->grade->feedback)
            {{-- Feedback dari Dosen (Tampilan Mahasiswa) --}}
            <div class="bg-white rounded-lg border border-[#E4E1D8] p-6 sm:p-8 space-y-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#555C68] flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#16324F] text-[18px]" aria-hidden="true">comment</span>
                    Umpan Balik dari Dosen Pengampu
                </h2>

                <div class="p-5 rounded-r-md bg-[#FAF9F6] border border-[#E4E1D8] border-l-4 border-l-[#16324F] text-[#181A1F] text-sm leading-relaxed whitespace-pre-line font-medium">
                    {{ $submission->grade->feedback }}
                </div>
            </div>
        @endcan

    </div>

</x-layout>
