<x-layout title="{{ $course->name }}">

    @php $role = auth()->user()?->role ?? (app()->environment(['local', 'testing']) ? session('demo_role', 'mahasiswa') : 'mahasiswa'); @endphp

    <div class="space-y-6">

        {{-- ── BREADCRUMB & MASTHEAD MATA KULIAH ──────────────────────────────── --}}
        <div class="space-y-4">
            <a href="{{ route('mata-kuliah.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#555C68] hover:text-[#16324F] transition-colors">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                Kembali ke Katalog Mata Kuliah
            </a>

            <header class="bg-white rounded-lg border border-[#E4E1D8] p-6 sm:p-8">
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-6">
                    <div class="space-y-3 max-w-3xl">
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <span class="font-mono px-2.5 py-0.5 rounded bg-[#16324F] text-white font-bold text-xs tracking-wider">
                                {{ $course->code }}
                            </span>
                            @php
                                $statusBadge = match($course->status) {
                                    'active'   => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                    'archived' => 'bg-[#EFECE4] text-[#555C68] border-[#DCD8CD]',
                                    default    => 'bg-amber-50 text-[#9A5B13] border-amber-200',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded text-xs font-bold border {{ $statusBadge }}">
                                {{ ucfirst($course->status) }}
                            </span>
                            <span class="text-xs text-[#6B7280] font-semibold">
                                &bull;&nbsp; Semester Ganjil 2026/2027
                            </span>
                        </div>

                        <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-[#181A1F] tracking-tight">
                            {{ $course->name }}
                        </h1>

                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-[#555C68] pt-1">
                            <span class="flex items-center gap-1.5 font-medium">
                                <span class="material-symbols-outlined text-[16px] text-[#16324F]" aria-hidden="true">person</span>
                                Dosen: <strong class="text-[#181A1F]">{{ $course->lecturer->name ?? 'Belum Ditentukan' }}</strong>
                            </span>
                            <span class="text-[#DCD8CD]">&bull;</span>
                            <span class="flex items-center gap-1.5 font-medium">
                                <span class="material-symbols-outlined text-[16px] text-[#16324F]" aria-hidden="true">fact_check</span>
                                Bobot: <strong class="text-[#181A1F] tabular-nums">{{ $course->sks }} SKS</strong>
                            </span>
                            <span class="text-[#DCD8CD]">&bull;</span>
                            <span class="flex items-center gap-1.5 font-medium">
                                <span class="material-symbols-outlined text-[16px] text-[#16324F]" aria-hidden="true">groups</span>
                                Peserta: <strong class="text-[#181A1F] tabular-nums">{{ $students->count() }} Mahasiswa</strong>
                            </span>
                        </div>

                        @if ($course->description)
                            <p class="text-[#555C68] text-xs sm:text-sm leading-relaxed pt-2 border-t border-[#EFECE4]">
                                {{ $course->description }}
                            </p>
                        @endif
                    </div>

                    @can('update', $course)
                        <a href="{{ route('mata-kuliah.edit', $course->id) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 min-h-[40px] rounded-md shrink-0 bg-[#FAF9F6] hover:bg-[#EFECE4] text-[#16324F] font-semibold text-xs border border-[#DCD8CD] transition-colors">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                            Edit Mata Kuliah
                        </a>
                    @endcan
                </div>
            </header>
        </div>

        {{-- ── TAB NAVIGASI (MATERI, TUGAS, MAHASISWA, PENGUMUMAN) ───────────────────── --}}
        <div x-data="{
                tab: (new URLSearchParams(window.location.search).get('tab'))
                     || (window.location.hash ? window.location.hash.substring(1) : null)
                     || '{{ request('tab', 'materi') }}',
                setTab(t) {
                    this.tab = t;
                    const url = new URL(window.location);
                    url.searchParams.set('tab', t);
                    window.history.replaceState({}, '', url);
                }
             }"
             x-init="
                window.addEventListener('popstate', () => {
                    tab = (new URLSearchParams(window.location.search).get('tab')) || 'materi';
                });
             ">

            {{-- Tab Header Bar --}}
            <div role="tablist" aria-label="Bagian Mata Kuliah" class="flex items-center gap-1 border-b border-[#DCD8CD] mb-6 overflow-x-auto">
                <button type="button" role="tab" :aria-selected="(tab === 'materi').toString()" @click="setTab('materi')"
                        :class="tab === 'materi'
                            ? 'border-b-2 border-[#16324F] text-[#16324F] bg-white font-bold'
                            : 'border-b-2 border-transparent text-[#555C68] hover:text-[#181A1F] hover:bg-[#EFECE4]/60 font-semibold'"
                        class="px-4 py-3 text-xs transition-colors flex items-center gap-2 cursor-pointer whitespace-nowrap rounded-t-md">
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">menu_book</span>
                    Materi Perkuliahan
                    <span :class="tab === 'materi' ? 'bg-[#16324F] text-white' : 'bg-[#EFECE4] text-[#555C68]'"
                          class="text-[11px] px-2 py-0.5 rounded font-bold tabular-nums">
                        {{ $materials->count() }}
                    </span>
                </button>

                <button type="button" role="tab" :aria-selected="(tab === 'tugas').toString()" @click="setTab('tugas')"
                        :class="tab === 'tugas'
                            ? 'border-b-2 border-[#16324F] text-[#16324F] bg-white font-bold'
                            : 'border-b-2 border-transparent text-[#555C68] hover:text-[#181A1F] hover:bg-[#EFECE4]/60 font-semibold'"
                        class="px-4 py-3 text-xs transition-colors flex items-center gap-2 cursor-pointer whitespace-nowrap rounded-t-md">
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">assignment</span>
                    Tugas &amp; Penilaian
                    <span :class="tab === 'tugas' ? 'bg-[#16324F] text-white' : 'bg-[#EFECE4] text-[#555C68]'"
                          class="text-[11px] px-2 py-0.5 rounded font-bold tabular-nums">
                        {{ $assignments->count() }}
                    </span>
                </button>

                <button type="button" role="tab" :aria-selected="(tab === 'mahasiswa').toString()" @click="setTab('mahasiswa')"
                        :class="tab === 'mahasiswa'
                            ? 'border-b-2 border-[#16324F] text-[#16324F] bg-white font-bold'
                            : 'border-b-2 border-transparent text-[#555C68] hover:text-[#181A1F] hover:bg-[#EFECE4]/60 font-semibold'"
                        class="px-4 py-3 text-xs transition-colors flex items-center gap-2 cursor-pointer whitespace-nowrap rounded-t-md">
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">school</span>
                    Peserta Kelas
                    <span :class="tab === 'mahasiswa' ? 'bg-[#16324F] text-white' : 'bg-[#EFECE4] text-[#555C68]'"
                          class="text-[11px] px-2 py-0.5 rounded font-bold tabular-nums">
                        {{ $students->count() }}
                    </span>
                </button>

                <button type="button" role="tab" :aria-selected="(tab === 'pengumuman').toString()" @click="setTab('pengumuman')"
                        :class="tab === 'pengumuman'
                            ? 'border-b-2 border-[#16324F] text-[#16324F] bg-white font-bold'
                            : 'border-b-2 border-transparent text-[#555C68] hover:text-[#181A1F] hover:bg-[#EFECE4]/60 font-semibold'"
                        class="px-4 py-3 text-xs transition-colors flex items-center gap-2 cursor-pointer whitespace-nowrap rounded-t-md">
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">campaign</span>
                    Pengumuman
                    <span :class="tab === 'pengumuman' ? 'bg-[#16324F] text-white' : 'bg-[#EFECE4] text-[#555C68]'"
                          class="text-[11px] px-2 py-0.5 rounded font-bold tabular-nums">
                        {{ $announcements->count() }}
                    </span>
                </button>
            </div>

            {{-- ═══════════════ TAB 1: MATERI PERKULIAHAN ═══════════════ --}}
            <div x-show="tab === 'materi'" x-cloak>
                <div class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                    <div class="px-6 py-4 border-b border-[#E4E1D8] bg-[#FAF9F6] flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-editorial text-lg font-bold text-[#181A1F]">Materi Perkuliahan</h2>
                            <p class="text-xs text-[#555C68] mt-0.5">
                                Berkas referensi, dokumen modul, dan tautan pembelajaran eksternal.
                            </p>
                        </div>
                        @can('create', [\App\Models\Material::class, $course])
                            <a href="{{ route('materi.create', $course->id) }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 min-h-[38px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                                Unggah Materi
                            </a>
                        @endcan
                    </div>

                    @if ($materials->isEmpty())
                        <div class="px-6 py-16 text-center">
                            <span class="material-symbols-outlined text-4xl text-[#9CA3AF] mb-3 inline-block" aria-hidden="true">folder_open</span>
                            <h3 class="font-editorial text-lg font-bold text-[#181A1F]">Belum ada materi perkuliahan</h3>
                            <p class="text-xs text-[#555C68] mt-1 max-w-sm mx-auto">
                                Dosen pengampu belum mengunggah materi atau berkas kuliah untuk kelas ini.
                            </p>
                            @can('create', [\App\Models\Material::class, $course])
                                <a href="{{ route('materi.create', $course->id) }}"
                                   class="inline-flex items-center gap-2 mt-4 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                                    Unggah Materi Pertama
                                </a>
                            @endcan
                        </div>
                    @else
                        <div class="divide-y divide-[#EFECE4]">
                            @foreach ($materials as $material)
                                @php
                                    $typeIcon = match($material->type) {
                                        'link'  => ['link',        'bg-sky-50 text-[#16324F] border-sky-200'],
                                        'text'  => ['article',     'bg-amber-50 text-[#9A5B13] border-amber-200'],
                                        default => ['attach_file', 'bg-emerald-50 text-emerald-800 border-emerald-200'],
                                    };
                                    $sizeLabel = $material->file_size
                                        ? round($material->file_size / 1024, 0) . ' KB'
                                        : null;
                                @endphp
                                <div class="px-6 py-4 hover:bg-[#FAF9F6] transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-start gap-3.5 flex-1 min-w-0">
                                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-md border shrink-0 mt-0.5 {{ $typeIcon[1] }}">
                                            <span class="material-symbols-outlined text-[19px]" aria-hidden="true">{{ $typeIcon[0] }}</span>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-bold text-[#181A1F] truncate text-sm">{{ $material->title }}</p>
                                            @if ($material->description)
                                                <p class="text-xs text-[#555C68] mt-0.5 line-clamp-2">{{ $material->description }}</p>
                                            @endif
                                            <div class="flex items-center gap-2 mt-1.5">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#EFECE4] text-[#555C68] border border-[#DCD8CD]">
                                                    {{ $material->type }}
                                                </span>
                                                @if ($sizeLabel)
                                                    <span class="text-xs text-[#DCD8CD]">&bull;</span>
                                                    <span class="text-xs text-[#6B7280] font-medium tabular-nums">{{ $sizeLabel }}</span>
                                                @endif
                                                <span class="text-xs text-[#DCD8CD]">&bull;</span>
                                                <span class="text-xs text-[#6B7280]">
                                                    {{ $material->created_at->translatedFormat('d M Y') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        @if ($material->type === 'link')
                                            <a href="{{ $material->external_url }}" target="_blank" rel="noopener"
                                               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] text-[#16324F] border border-[#DCD8CD] text-xs font-semibold transition-colors">
                                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">open_in_new</span>
                                                Buka Tautan
                                            </a>
                                        @elseif ($material->type === 'file')
                                            <a href="{{ route('materi.download', $material->id) }}"
                                               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-semibold transition-colors">
                                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">download</span>
                                                Unduh Berkas
                                            </a>
                                        @else
                                            <span class="text-xs text-[#6B7280] italic">Dokumen Teks</span>
                                        @endif

                                        @can('delete', $material)
                                            <form action="{{ route('materi.destroy', $material->id) }}"
                                                  method="POST" class="inline"
                                                  onsubmit="return confirm('Hapus berkas materi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        aria-label="Hapus materi"
                                                        class="inline-flex items-center px-2.5 py-1.5 rounded-md bg-rose-50 text-[#991B1B] border border-rose-200 text-xs font-semibold hover:bg-rose-100 transition-colors">
                                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">delete</span>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- ═══════════════ TAB 2: TUGAS PERKULIAHAN ═══════════════ --}}
            <div x-show="tab === 'tugas'" x-cloak>
                <div class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                    <div class="px-6 py-4 border-b border-[#E4E1D8] bg-[#FAF9F6] flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-editorial text-lg font-bold text-[#181A1F]">Daftar Tugas</h2>
                            <p class="text-xs text-[#555C68] mt-0.5">
                                Seluruh tugas praktikum dan proyek yang harus dikerjakan mahasiswa.
                            </p>
                        </div>
                        @can('create', [\App\Models\Assignment::class, $course])
                            <a href="{{ route('tugas.create', $course->id) }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 min-h-[38px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add_task</span>
                                Buat Tugas Baru
                            </a>
                        @endcan
                    </div>

                    @if ($assignments->isEmpty())
                        <div class="px-6 py-16 text-center">
                            <span class="material-symbols-outlined text-4xl text-[#9CA3AF] mb-3 inline-block" aria-hidden="true">assignment</span>
                            <h3 class="font-editorial text-lg font-bold text-[#181A1F]">Belum ada tugas</h3>
                            <p class="text-xs text-[#555C68] mt-1 max-w-sm mx-auto">
                                Belum ada penugasan aktif pada mata kuliah ini.
                            </p>
                            @can('create', [\App\Models\Assignment::class, $course])
                                <a href="{{ route('tugas.create', $course->id) }}"
                                   class="inline-flex items-center gap-2 mt-4 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                                    Buat Tugas Pertama
                                </a>
                            @endcan
                        </div>
                    @else
                        <div class="divide-y divide-[#EFECE4]">
                            @foreach ($assignments as $assignment)
                                @php
                                    $isPast   = now()->isAfter($assignment->due_at);
                                    $isClosed = $assignment->status === 'closed';
                                    $isDraft  = $assignment->status === 'draft';
                                    $statusBadge = match(true) {
                                        $isDraft  => ['bg-[#EFECE4] text-[#555C68] border-[#DCD8CD]',  'DRAFT'],
                                        $isClosed => ['bg-rose-50 text-[#991B1B] border-rose-200',       'DITUTUP'],
                                        $isPast   => ['bg-amber-50 text-[#9A5B13] border-amber-200',     'LEWAT TENGGAT'],
                                        default   => ['bg-emerald-50 text-emerald-800 border-emerald-200','AKTIF'],
                                    };
                                @endphp

                                <div class="px-6 py-5 hover:bg-[#FAF9F6] transition-colors">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                                                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold border {{ $statusBadge[0] }}">
                                                    {{ $statusBadge[1] }}
                                                </span>
                                                <span class="text-xs font-semibold text-[#555C68] bg-[#EFECE4] px-2 py-0.5 rounded tabular-nums">
                                                    Maks. {{ number_format($assignment->max_score, 0) }} Poin
                                                </span>
                                            </div>

                                            <h3 class="font-bold text-[#181A1F] text-base truncate">
                                                {{ $assignment->title }}
                                            </h3>

                                            <p class="text-xs text-[#555C68] mt-1 flex items-center gap-1.5 flex-wrap">
                                                <span class="material-symbols-outlined text-[15px] text-[#6B7280]" aria-hidden="true">schedule</span>
                                                <span>Tenggat: <strong class="text-[#181A1F]">{{ $assignment->due_at->translatedFormat('d M Y, H:i') }} WITA</strong></span>
                                                @if ($assignment->allow_late)
                                                    <span class="ml-1 text-[#9A5B13] font-semibold bg-amber-50 px-2 py-0.5 rounded border border-amber-200">(Toleransi Keterlambatan)</span>
                                                @endif
                                            </p>
                                        </div>

                                        <div class="flex items-center gap-2 shrink-0 flex-wrap">
                                            @if ($role === 'mahasiswa')
                                                @php
                                                    $mySub = $assignment->submissions->first();
                                                @endphp
                                                @if ($mySub)
                                                    @if ($mySub->grade)
                                                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-xs font-bold tabular-nums bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">verified</span>
                                                            Nilai: {{ $mySub->grade->score }} / {{ $assignment->max_score }}
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">check_circle</span>
                                                            Sudah Dikumpulkan
                                                        </span>
                                                    @endif

                                                    <a href="{{ route('submissions.show', $mySub->id) }}"
                                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition-colors">
                                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">visibility</span>
                                                        Lihat Lembar Pengumpulan
                                                    </a>

                                                    <a href="{{ route('tugas.show', $assignment->id) }}"
                                                       class="inline-flex items-center gap-1 px-3 py-2 rounded-md bg-white hover:bg-[#EFECE4] border border-[#DCD8CD] text-[#181A1F] text-xs font-semibold transition-colors">
                                                        Detail
                                                    </a>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded text-xs font-semibold bg-amber-50 text-[#9A5B13] border border-amber-200">
                                                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">pending</span>
                                                        Belum Mengumpulkan
                                                    </span>
                                                    <a href="{{ route('tugas.show', $assignment->id) }}"
                                                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white text-xs font-bold transition-colors">
                                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">upload_file</span>
                                                        Kumpulkan Tugas
                                                    </a>
                                                @endif
                                            @elseif ($role === 'dosen')
                                                <span class="text-xs text-[#555C68] font-semibold px-2.5 py-1 rounded bg-[#EFECE4] tabular-nums">
                                                    {{ $assignment->submissions->count() }} Pengumpulan
                                                </span>
                                                <a href="{{ route('tugas.show', $assignment->id) }}#daftar-submission"
                                                   class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white text-xs font-bold transition-colors">
                                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">rate_review</span>
                                                    Nilai Pengumpulan
                                                </a>
                                                @can('update', $assignment)
                                                    <a href="{{ route('tugas.edit', $assignment->id) }}"
                                                       class="inline-flex items-center gap-1 px-3 py-2 rounded-md bg-white hover:bg-[#FAF9F6] text-[#9A5B13] border border-[#DCD8CD] text-xs font-semibold transition-colors">
                                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">edit</span>
                                                        Edit
                                                    </a>
                                                @endcan
                                            @elseif ($role === 'admin')
                                                <a href="{{ route('tugas.show', $assignment->id) }}"
                                                   class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] text-[#16324F] border border-[#DCD8CD] text-xs font-semibold transition-colors">
                                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">visibility</span>
                                                    Lihat Tugas
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- ═══════════════ TAB 3: PESERTA KELAS (ENROLLMENT) ═══════════════ --}}
            <div x-show="tab === 'mahasiswa'" x-cloak>
                <div class="space-y-6">

                    {{-- Form Daftarkan Mahasiswa (Khusus Admin & Dosen Pengampu) --}}
                    @can('update', $course)
                        <div class="bg-white rounded-lg border border-[#E4E1D8] p-6">
                            <h3 class="font-editorial text-lg font-bold text-[#181A1F] mb-1">Daftarkan Mahasiswa ke Kelas Ini</h3>
                            <p class="text-xs text-[#555C68] mb-4">
                                Tambahkan mahasiswa aktif ke daftar peserta <strong class="text-[#181A1F]">{{ $course->code }} &bull; {{ $course->name }}</strong>.
                            </p>

                            @if ($availableStudents->isEmpty())
                                <div class="bg-[#F7F6F2] text-[#555C68] px-4 py-3 rounded-md text-xs font-medium border border-[#DCD8CD] flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[#6B7280] text-[18px]" aria-hidden="true">info</span>
                                    Semua mahasiswa aktif dalam sistem telah terdaftar pada kelas mata kuliah ini.
                                </div>
                            @else
                                <form action="{{ route('mata-kuliah.enroll', $course->id) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                                    @csrf
                                    <div class="flex-1">
                                        <label for="enroll_user_id" class="sr-only">Pilih Mahasiswa</label>
                                        <select name="user_id" id="enroll_user_id" required
                                                oninvalid="this.setCustomValidity('Silakan pilih mahasiswa terlebih dahulu.')"
                                                oninput="this.setCustomValidity('')"
                                                class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none py-2.5 px-3">
                                            <option value="">-- Pilih Mahasiswa untuk Didaftarkan --</option>
                                            @foreach ($availableStudents as $mhs)
                                                <option value="{{ $mhs->id }}">
                                                    {{ $mhs->name }} ({{ $mhs->nim_nip ?? 'NIM belum ada' }}) — {{ $mhs->email }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[42px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors shrink-0">
                                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">add_circle</span>
                                        Daftarkan Mahasiswa
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endcan

                    {{-- Tabel Mahasiswa Terdaftar --}}
                    <div class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                        <div class="px-6 py-4 border-b border-[#E4E1D8] bg-[#FAF9F6] flex items-center justify-between">
                            <div>
                                <h2 class="font-editorial text-lg font-bold text-[#181A1F]">Daftar Mahasiswa Terdaftar</h2>
                                <p class="text-xs text-[#555C68] mt-0.5">
                                    Total {{ $students->count() }} mahasiswa aktif terdaftar pada kelas ini.
                                </p>
                            </div>
                        </div>

                        @if ($students->isEmpty())
                            <div class="p-12 text-center">
                                <span class="material-symbols-outlined text-4xl text-[#9CA3AF] mb-2 inline-block" aria-hidden="true">group_off</span>
                                <p class="font-editorial text-base font-bold text-[#181A1F]">Belum ada mahasiswa terdaftar</p>
                                <p class="text-xs text-[#555C68] mt-1">Gunakan formulir pendaftaran di atas untuk menambahkan peserta kelas.</p>
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm text-[#555C68]">
                                    <thead class="bg-[#F7F6F2] text-[11px] uppercase font-bold text-[#555C68] tracking-wider border-b border-[#E4E1D8]">
                                        <tr>
                                            <th class="px-6 py-3">#</th>
                                            <th class="px-6 py-3">Nama Mahasiswa</th>
                                            <th class="px-6 py-3">NIM</th>
                                            @if (in_array($role, ['admin', 'dosen']))
                                                <th class="px-6 py-3">Email</th>
                                            @endif
                                            <th class="px-6 py-3">Terdaftar Sejak</th>
                                            @can('update', $course)
                                                <th class="px-6 py-3 text-right">Aksi</th>
                                            @endcan
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#EFECE4]">
                                        @foreach ($students as $index => $student)
                                            <tr class="hover:bg-[#FAF9F6] transition-colors">
                                                <td class="px-6 py-4 font-medium text-[#6B7280] text-xs tabular-nums">
                                                    {{ $index + 1 }}
                                                </td>
                                                <td class="px-6 py-4 font-bold text-[#181A1F]">
                                                    <div class="flex items-center gap-2.5">
                                                        <span class="w-7 h-7 rounded bg-[#EFECE4] border border-[#DCD8CD] text-[#16324F] flex items-center justify-center text-xs font-bold shrink-0">
                                                            {{ strtoupper(substr($student->name, 0, 1)) }}
                                                        </span>
                                                        <span>{{ $student->name }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 font-mono text-xs text-[#555C68] font-medium">
                                                    {{ $student->nim_nip ?? '—' }}
                                                </td>
                                                @if (in_array($role, ['admin', 'dosen']))
                                                    <td class="px-6 py-4 text-xs text-[#555C68] font-mono">
                                                        {{ $student->email }}
                                                    </td>
                                                @endif
                                                <td class="px-6 py-4 text-xs text-[#555C68]">
                                                    {{ $student->pivot->enrolled_at ? \Carbon\Carbon::parse($student->pivot->enrolled_at)->translatedFormat('d M Y') : '—' }}
                                                </td>
                                                @can('update', $course)
                                                    <td class="px-6 py-4 text-right">
                                                        <form action="{{ route('mata-kuliah.unenroll', ['course' => $course->id, 'student' => $student->id]) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Keluarkan mahasiswa {{ $student->name }} dari mata kuliah ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="inline-flex items-center gap-1 text-xs text-[#991B1B] font-semibold px-3 py-1.5 rounded-md bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-colors"
                                                                    title="Keluarkan dari MK">
                                                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">person_remove</span>
                                                                Keluarkan
                                                            </button>
                                                        </form>
                                                    </td>
                                                @endcan
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                </div>
            </div>

            {{-- ═══════════════ TAB 4: PENGUMUMAN MATA KULIAH ═══════════════ --}}
            <div x-show="tab === 'pengumuman'" x-cloak>
                <div class="space-y-6">

                    @can('create', [\App\Models\Announcement::class, $course])
                        <div class="bg-white rounded-lg border border-[#E4E1D8] p-6">
                            <h2 class="font-editorial text-lg font-bold text-[#181A1F] flex items-center gap-2 mb-4">
                                <span class="material-symbols-outlined text-[#16324F]" aria-hidden="true">campaign</span>
                                Buat Pengumuman Kelas
                            </h2>
                            <form method="POST" action="{{ route('pengumuman.store', $course->id) }}" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="announcement-title" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-1.5">
                                        Judul Pengumuman
                                    </label>
                                    <input id="announcement-title"
                                           type="text"
                                           name="title"
                                           value="{{ old('title') }}"
                                           placeholder="Contoh: Jadwal Kuis & Penggantian Ruang Kuliah"
                                           class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-3.5 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none">
                                    @error('title')
                                        <p class="text-xs text-[#991B1B] mt-1 font-semibold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="announcement-content" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-1.5">
                                        Isi Pengumuman
                                    </label>
                                    <textarea id="announcement-content"
                                              name="content"
                                              rows="3"
                                              placeholder="Tuliskan informasi penting untuk seluruh mahasiswa di kelas ini..."
                                              class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-3.5 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none">{{ old('content') }}</textarea>
                                    @error('content')
                                        <p class="text-xs text-[#991B1B] mt-1 font-semibold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-[#555C68] cursor-pointer">
                                        <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned') ? 'checked' : '' }}
                                               class="rounded border-[#DCD8CD] text-[#16324F] focus:ring-[#16324F]">
                                        <span>Sematkan di bagian atas (Pin)</span>
                                    </label>

                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-4 py-2.5 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">send</span>
                                        Terbitkan &amp; Kirim Notifikasi
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endcan

                    <div class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                        <div class="px-6 py-4 border-b border-[#E4E1D8] bg-[#FAF9F6] flex items-center justify-between">
                            <div>
                                <h2 class="font-editorial text-lg font-bold text-[#181A1F]">Papan Pengumuman Kelas</h2>
                                <p class="text-xs text-[#555C68] mt-0.5">
                                    Informasi resmi dan pembaruan jadwal dari dosen pengampu mata kuliah.
                                </p>
                            </div>
                        </div>

                        @if ($announcements->isEmpty())
                            <div class="p-12 text-center">
                                <span class="material-symbols-outlined text-4xl text-[#9CA3AF] mb-2 inline-block" aria-hidden="true">notifications_off</span>
                                <p class="font-editorial text-base font-bold text-[#181A1F]">Belum ada pengumuman</p>
                                <p class="text-xs text-[#555C68] mt-1">Pengumuman dari dosen pengampu akan tampil di sini.</p>
                            </div>
                        @else
                            <div class="divide-y divide-[#EFECE4]">
                                @foreach ($announcements as $announcement)
                                    <div class="p-6 {{ $announcement->is_pinned ? 'bg-[#FAF9F6] border-l-4 border-l-[#16324F]' : 'bg-white' }}">
                                        <div class="flex items-start justify-between gap-4">
                                            <div class="space-y-1.5">
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    @if ($announcement->is_pinned)
                                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#EFECE4] border border-[#DCD8CD] text-[#16324F] text-[11px] font-bold">
                                                            <span class="material-symbols-outlined text-[13px]" aria-hidden="true">push_pin</span>
                                                            Disematkan
                                                        </span>
                                                    @endif
                                                    <h3 class="text-sm font-bold text-[#181A1F]">
                                                        {{ $announcement->title }}
                                                    </h3>
                                                </div>
                                                <p class="text-xs text-[#555C68]">
                                                    Oleh <strong class="text-[#181A1F]">{{ $announcement->author?->name ?? 'Dosen Pengampu' }}</strong>
                                                    &bull; {{ $announcement->created_at?->translatedFormat('d M Y, H:i') }}
                                                </p>
                                                <p class="text-sm text-[#181A1F] leading-relaxed whitespace-pre-line pt-1">
                                                    {{ $announcement->content }}
                                                </p>
                                            </div>

                                            @can('delete', $announcement)
                                                <form action="{{ route('pengumuman.destroy', $announcement->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Hapus pengumuman ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1 text-xs text-[#991B1B] font-semibold px-3 py-1.5 rounded-md bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-colors shrink-0">
                                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">delete</span>
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                </div>
            </div>

        </div>{{-- end x-data --}}

    </div>

</x-layout>
