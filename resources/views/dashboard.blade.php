<x-layout title="Dashboard">

    <div class="space-y-8">

        {{-- ============================================================
             HEADER EDITORIAL DASHBOARD (Bersih, Tanpa Hero Dark Box)
             ============================================================ --}}
        <header class="border-b border-[#DCD8CD] pb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2 text-xs font-bold">
                    @if ($role === 'admin')
                        <span class="px-2 py-0.5 rounded bg-rose-50 text-[#991B1B] border border-rose-200">Administrator LMS</span>
                    @elseif ($role === 'dosen')
                        <span class="px-2 py-0.5 rounded bg-amber-50 text-[#9A5B13] border border-amber-200">Dosen Pengampu</span>
                    @else
                        <span class="px-2 py-0.5 rounded bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD]">Mahasiswa Aktif</span>
                    @endif
                    <span class="text-[#555C68] font-medium">&bull; Semester Ganjil 2026/2027</span>
                </div>

                <h1 class="font-editorial text-3xl sm:text-4xl font-bold tracking-tight text-[#181A1F]">
                    Selamat Datang, {{ $activeUser?->name ?? 'Pengguna' }}
                </h1>

                <p class="text-[#555C68] text-sm max-w-3xl">
                    @if ($role === 'admin')
                        Kelola data akun pengguna, mata kuliah, pendaftaran peserta kelas, dan pantauan pengumpulan tugas.
                    @elseif ($role === 'dosen')
                        Kelola mata kuliah yang Anda ampu, publikasikan materi ajar, buat tugas baru, dan nilai pengumpulan mahasiswa.
                    @else
                        Akses materi perkuliahan, pantau tenggat waktu tugas, kirim berkas jawaban, dan periksa perolehan nilai.
                    @endif
                </p>
            </div>
        </header>

        {{-- ============================================================
             RINGKASAN ANGKA AKADEMIK (Satu Panel Ledger Terpadu)
             ============================================================ --}}
        <section aria-label="Ringkasan Akademik" class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
            <div class="grid grid-cols-1 sm:grid-cols-2 @if($role==='admin') lg:grid-cols-5 @else lg:grid-cols-4 @endif divide-y sm:divide-y-0 sm:divide-x divide-[#E4E1D8]">

                <div class="p-5">
                    <p class="text-xs font-bold text-[#555C68]">Mata Kuliah</p>
                    <p class="font-editorial text-3xl font-bold text-[#181A1F] mt-1 tabular-nums">{{ $stats['mata_kuliah'] }}</p>
                    <p class="text-xs text-[#7A818E] mt-1">
                        @if($role==='dosen') yang Anda ampu
                        @elseif($role==='mahasiswa') yang Anda ikuti
                        @else total di sistem
                        @endif
                    </p>
                </div>

                <div class="p-5">
                    <p class="text-xs font-bold text-[#555C68]">Periode Berjalan</p>
                    <p class="font-editorial text-3xl font-bold text-[#16324F] mt-1">Ganjil</p>
                    <p class="text-xs text-[#7A818E] mt-1">Tahun Ajaran 2026/2027</p>
                </div>

                <div class="p-5">
                    <p class="text-xs font-bold text-[#555C68]">Total SKS</p>
                    <p class="font-editorial text-3xl font-bold text-[#181A1F] mt-1 tabular-nums">{{ $stats['total_sks'] }}</p>
                    <p class="text-xs text-[#7A818E] mt-1">
                        @if($role==='mahasiswa') SKS yang diambil @else SKS kurikulum aktif @endif
                    </p>
                </div>

                @if ($role === 'admin')
                    <div class="p-5">
                        <p class="text-xs font-bold text-[#555C68]">Mahasiswa</p>
                        <p class="font-editorial text-3xl font-bold text-[#181A1F] mt-1 tabular-nums">{{ $stats['total_mahasiswa'] }}</p>
                        <p class="text-xs text-[#7A818E] mt-1">Mahasiswa terdaftar</p>
                    </div>

                    <div class="p-5">
                        <p class="text-xs font-bold text-[#555C68]">Dosen</p>
                        <p class="font-editorial text-3xl font-bold text-[#181A1F] mt-1 tabular-nums">{{ $stats['total_dosen'] }}</p>
                        <p class="text-xs text-[#7A818E] mt-1">Tenaga pengajar aktif</p>
                    </div>
                @elseif ($role === 'dosen')
                    <div class="p-5">
                        <p class="text-xs font-bold text-[#555C68]">Mahasiswa Bimbingan</p>
                        <p class="font-editorial text-3xl font-bold text-[#181A1F] mt-1 tabular-nums">{{ $stats['total_mahasiswa'] }}</p>
                        <p class="text-xs text-[#7A818E] mt-1">Terdaftar pada kelas Anda</p>
                    </div>
                @else
                    <div class="p-5">
                        <p class="text-xs font-bold text-[#555C68]">Tugas Aktif</p>
                        <p class="font-editorial text-3xl font-bold text-[#9A5B13] mt-1 tabular-nums">{{ $stats['tugas_aktif'] }}</p>
                        <p class="text-xs text-[#7A818E] mt-1">Perlu diperhatikan tenggatnya</p>
                    </div>
                @endif

            </div>
        </section>

        {{-- ============================================================
             KONTEN UTAMA SESUAI PERAN
             ============================================================ --}}

        @if ($role === 'admin')

            {{-- Tabel Manajemen Pengguna --}}
            <section class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E1D8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-[#FAF9F6]">
                    <div>
                        <h2 class="font-editorial text-xl font-bold text-[#181A1F]">Manajemen Pengguna</h2>
                        <p class="text-xs text-[#555C68] mt-0.5">Kelola akun administrator, dosen pengajar, dan mahasiswa.</p>
                    </div>
                    <a href="{{ route('pengguna.create') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors self-start sm:self-auto">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">person_add</span>
                        <span>Tambah Pengguna</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-xs font-bold text-[#555C68]">
                            <tr>
                                <th class="px-6 py-3 text-left">Nama</th>
                                <th class="px-6 py-3 text-left">Email</th>
                                <th class="px-6 py-3 text-left">NIM / NIP</th>
                                <th class="px-6 py-3 text-center">Peran</th>
                                <th class="px-6 py-3 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE4]">
                            @forelse ($allUsers as $user)
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="px-6 py-3.5 font-bold text-[#181A1F]">{{ $user->name }}</td>
                                    <td class="px-6 py-3.5 text-[#555C68] text-xs font-mono">{{ $user->email }}</td>
                                    <td class="px-6 py-3.5 text-[#555C68] text-xs font-mono tabular-nums">{{ $user->nim_nip ?? '—' }}</td>
                                    <td class="px-6 py-3.5 text-center">
                                        @php
                                            $rolePill = match($user->role) {
                                                'admin' => 'bg-rose-50 text-[#991B1B] border-rose-200',
                                                'dosen' => 'bg-amber-50 text-[#9A5B13] border-amber-200',
                                                default => 'bg-[#EFECE4] text-[#16324F] border-[#DCD8CD]',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold border {{ $rolePill }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5 flex-nowrap">
                                            <a href="{{ route('pengguna.edit', $user->id) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-white hover:bg-[#EFECE4] text-[#181A1F] border border-[#DCD8CD] text-xs font-semibold transition-colors">
                                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>
                                            <form action="{{ route('pengguna.destroy', $user->id) }}"
                                                  method="POST" class="inline-flex shrink-0"
                                                  onsubmit="return confirm('Hapus akun pengguna ini? Data terkait mungkin ikut terpengaruh.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-rose-50 hover:bg-rose-100 text-[#991B1B] border border-rose-200 text-xs font-semibold transition-colors cursor-pointer">
                                                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">delete</span>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-[#555C68] text-xs">
                                        Belum ada data pengguna yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Tabel Manajemen Mata Kuliah (Admin) --}}
            <section class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E1D8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-[#FAF9F6]">
                    <div>
                        <h2 class="font-editorial text-xl font-bold text-[#181A1F]">Manajemen Mata Kuliah</h2>
                        <p class="text-xs text-[#555C68] mt-0.5">Kelola kurikulum, alokasi dosen pengampu, dan status perkuliahan.</p>
                    </div>
                    <a href="{{ route('mata-kuliah.create') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors self-start sm:self-auto">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                        <span>Tambah Mata Kuliah</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-xs font-bold text-[#555C68]">
                            <tr>
                                <th class="px-6 py-3 text-left">Kode</th>
                                <th class="px-6 py-3 text-left">Nama Mata Kuliah</th>
                                <th class="px-6 py-3 text-center">SKS</th>
                                <th class="px-6 py-3 text-left">Dosen Pengampu</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="px-6 py-3 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE4]">
                            @forelse ($courses as $course)
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="px-6 py-3.5">
                                        <span class="px-2 py-0.5 rounded bg-[#EFECE4] border border-[#DCD8CD] text-[#16324F] font-mono font-bold text-xs">
                                            {{ $course->code }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 font-bold text-[#181A1F]">{{ $course->name }}</td>
                                    <td class="px-6 py-3.5 text-center font-bold text-[#181A1F] tabular-nums">{{ $course->sks }}</td>
                                    <td class="px-6 py-3.5 text-[#555C68] text-xs font-medium">{{ $course->lecturer->name ?? 'Belum Ditugaskan' }}</td>
                                    <td class="px-6 py-3.5 text-center">
                                        @php
                                            $courseStatusBadge = match($course->status) {
                                                'active'   => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                                'archived' => 'bg-stone-100 text-stone-700 border-stone-300',
                                                default    => 'bg-amber-50 text-[#9A5B13] border-amber-200',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold border {{ $courseStatusBadge }}">
                                            {{ ucfirst($course->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5 flex-nowrap">
                                            <a href="{{ route('mata-kuliah.show', $course->id) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] text-[#16324F] border border-[#DCD8CD] text-xs font-semibold transition-colors">
                                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">visibility</span>
                                                <span>Detail</span>
                                            </a>
                                            <a href="{{ route('mata-kuliah.edit', $course->id) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-white hover:bg-[#EFECE4] text-[#181A1F] border border-[#DCD8CD] text-xs font-semibold transition-colors">
                                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>
                                            <form action="{{ route('mata-kuliah.destroy', $course->id) }}"
                                                  method="POST" class="inline-flex shrink-0"
                                                  onsubmit="return confirm('Hapus mata kuliah ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-rose-50 hover:bg-rose-100 text-[#991B1B] border border-rose-200 text-xs font-semibold transition-colors cursor-pointer">
                                                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">delete</span>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-[#555C68] text-xs">
                                        Belum ada mata kuliah yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Tabel Pengumpulan Tugas Terbaru (Admin) --}}
            <section class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E1D8] flex items-center justify-between bg-[#FAF9F6]">
                    <div>
                        <h2 class="font-editorial text-xl font-bold text-[#181A1F]">Pengumpulan Mahasiswa Terbaru</h2>
                        <p class="text-xs text-[#555C68] mt-0.5">Pantauan seluruh pengumpulan tugas mahasiswa di sistem EduKampus.</p>
                    </div>
                    <a href="{{ route('submissions.index') }}"
                       class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-white hover:bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] font-bold text-xs transition-colors">
                        <span>Lihat Semua</span>
                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-xs font-bold text-[#555C68]">
                            <tr>
                                <th class="px-6 py-3 text-left">Mahasiswa</th>
                                <th class="px-6 py-3 text-left">Tugas &amp; Mata Kuliah</th>
                                <th class="px-6 py-3 text-left">Waktu Kumpul</th>
                                <th class="px-6 py-3 text-center">Status Nilai</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE4]">
                            @forelse ($recentSubmissions as $sub)
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="px-6 py-3.5">
                                        <p class="font-bold text-[#181A1F]">{{ $sub->student->name ?? 'Mahasiswa' }}</p>
                                        <p class="text-xs text-[#555C68] font-mono">{{ $sub->student->nim_nip ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <p class="font-bold text-[#181A1F]">{{ $sub->assignment->title ?? 'Tugas' }}</p>
                                        <p class="text-xs text-[#555C68]">{{ $sub->assignment->course->name ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-3.5 text-xs text-[#555C68] font-medium tabular-nums">
                                        {{ $sub->submitted_at ? $sub->submitted_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                                    </td>
                                    <td class="px-6 py-3.5 text-center">
                                        @if ($sub->grade)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 tabular-nums">
                                                {{ $sub->grade->score }} / {{ $sub->assignment->max_score }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold bg-amber-50 text-[#9A5B13] border border-amber-200">
                                                Belum Dinilai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        <a href="{{ route('submissions.show', $sub->id) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-xs font-semibold bg-white hover:bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] transition-colors">
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">visibility</span>
                                            <span>Lihat</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-[#555C68] text-xs">
                                        Belum ada pengumpulan tugas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        @elseif ($role === 'dosen')

            {{-- Tabel Mata Kuliah yang Diampu --}}
            <section class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E1D8] bg-[#FAF9F6]">
                    <h2 class="font-editorial text-xl font-bold text-[#181A1F]">Mata Kuliah yang Anda Ampu</h2>
                    <p class="text-xs text-[#555C68] mt-0.5">Kelola enrollment mahasiswa, unggah materi perkuliahan, dan buat tugas.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-xs font-bold text-[#555C68]">
                            <tr>
                                <th class="px-6 py-3 text-left">Kode</th>
                                <th class="px-6 py-3 text-left">Nama Mata Kuliah</th>
                                <th class="px-6 py-3 text-center">SKS</th>
                                <th class="px-6 py-3 text-center">Mahasiswa</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="px-6 py-3 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE4]">
                            @forelse ($courses as $course)
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="px-6 py-3.5">
                                        <span class="px-2 py-0.5 rounded bg-[#EFECE4] border border-[#DCD8CD] text-[#16324F] font-mono font-bold text-xs">
                                            {{ $course->code }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 font-bold text-[#181A1F]">{{ $course->name }}</td>
                                    <td class="px-6 py-3.5 text-center font-bold text-[#181A1F] tabular-nums">{{ $course->sks }}</td>
                                    <td class="px-6 py-3.5 text-center text-xs font-semibold text-[#555C68] tabular-nums">
                                        {{ $course->students_count ?? ($course->relationLoaded('students') ? $course->students->count() : 0) }} orang
                                    </td>
                                    <td class="px-6 py-3.5 text-center">
                                        @php
                                            $courseStatusBadge = match($course->status) {
                                                'active'   => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                                'archived' => 'bg-stone-100 text-stone-700 border-stone-300',
                                                default    => 'bg-amber-50 text-[#9A5B13] border-amber-200',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold border {{ $courseStatusBadge }}">
                                            {{ ucfirst($course->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5 flex-nowrap">
                                            <a href="{{ route('mata-kuliah.show', $course->id) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white text-xs font-semibold transition-colors"
                                               title="Buka Kelas">
                                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">visibility</span>
                                                <span>Kelola Kelas</span>
                                            </a>
                                            <a href="{{ route('mata-kuliah.edit', $course->id) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-white hover:bg-[#EFECE4] text-[#181A1F] border border-[#DCD8CD] text-xs font-semibold transition-colors"
                                               title="Edit Mata Kuliah">
                                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-[#555C68] text-xs">
                                        Anda belum mengampu mata kuliah apa pun.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Tabel Pengumpulan Tugas Perlu Dinilai (Dosen) --}}
            <section class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E1D8] flex items-center justify-between bg-[#FAF9F6]">
                    <div>
                        <h2 class="font-editorial text-xl font-bold text-[#181A1F]">Pengumpulan Mahasiswa Perlu Dinilai</h2>
                        <p class="text-xs text-[#555C68] mt-0.5">Berkas tugas yang dikumpulkan mahasiswa pada mata kuliah yang Anda ampu.</p>
                    </div>
                    <a href="{{ route('submissions.index') }}"
                       class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-white hover:bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] font-bold text-xs transition-colors">
                        <span>Semua Pengumpulan</span>
                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-xs font-bold text-[#555C68]">
                            <tr>
                                <th class="px-6 py-3 text-left">Mahasiswa</th>
                                <th class="px-6 py-3 text-left">Tugas &amp; Mata Kuliah</th>
                                <th class="px-6 py-3 text-left">Waktu Kumpul</th>
                                <th class="px-6 py-3 text-center">Status Nilai</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE4]">
                            @forelse ($recentSubmissions as $sub)
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="px-6 py-3.5">
                                        <p class="font-bold text-[#181A1F]">{{ $sub->student->name ?? 'Mahasiswa' }}</p>
                                        <p class="text-xs text-[#555C68] font-mono">{{ $sub->student->nim_nip ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <p class="font-bold text-[#181A1F]">{{ $sub->assignment->title ?? 'Tugas' }}</p>
                                        <p class="text-xs text-[#555C68]">{{ $sub->assignment->course->name ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-3.5 text-xs text-[#555C68] font-medium tabular-nums">
                                        {{ $sub->submitted_at ? $sub->submitted_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                                    </td>
                                    <td class="px-6 py-3.5 text-center">
                                        @if ($sub->grade)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 tabular-nums">
                                                {{ $sub->grade->score }} / {{ $sub->assignment->max_score }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold bg-amber-50 text-[#9A5B13] border border-amber-200">
                                                Belum Dinilai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        <a href="{{ route('submissions.show', $sub->id) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-bold transition-colors
                                                  {{ $sub->grade ? 'bg-white hover:bg-[#EFECE4] text-[#181A1F] border border-[#DCD8CD]' : 'bg-[#16324F] hover:bg-[#0E2338] text-white' }}">
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">rate_review</span>
                                            <span>{{ $sub->grade ? 'Lihat / Edit' : 'Buka & Nilai' }}</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-[#555C68] text-xs">
                                        Belum ada pengumpulan tugas dari mahasiswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        @else

            {{-- Tabel Mata Kuliah yang Diikuti (Mahasiswa) --}}
            <section class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E1D8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-[#FAF9F6]">
                    <div>
                        <h2 class="font-editorial text-xl font-bold text-[#181A1F]">Mata Kuliah yang Anda Ikuti</h2>
                        <p class="text-xs text-[#555C68] mt-0.5">Akses materi kuliah terbaru dan periksa tugas yang perlu dikumpulkan.</p>
                    </div>
                    <a href="{{ route('mata-kuliah.index') }}"
                       class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-white hover:bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] font-bold text-xs transition-colors self-start sm:self-auto">
                        <span>Katalog Mata Kuliah</span>
                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-xs font-bold text-[#555C68]">
                            <tr>
                                <th class="px-6 py-3 text-left">Kode</th>
                                <th class="px-6 py-3 text-left">Nama Mata Kuliah</th>
                                <th class="px-6 py-3 text-center">SKS</th>
                                <th class="px-6 py-3 text-left">Dosen Pengampu</th>
                                <th class="px-6 py-3 text-center">Tugas Aktif</th>
                                <th class="px-6 py-3 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE4]">
                            @forelse ($courses as $course)
                                @php
                                    $activeTasks = $course->active_assignments_count ?? $course->assignments()->where('status', 'active')->count();
                                @endphp
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="px-6 py-3.5">
                                        <span class="px-2 py-0.5 rounded bg-[#EFECE4] border border-[#DCD8CD] text-[#16324F] font-mono font-bold text-xs">
                                            {{ $course->code }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 font-bold text-[#181A1F]">{{ $course->name }}</td>
                                    <td class="px-6 py-3.5 text-center font-bold text-[#181A1F] tabular-nums">{{ $course->sks }}</td>
                                    <td class="px-6 py-3.5 text-[#555C68] text-xs font-medium">{{ $course->lecturer->name ?? 'Belum Ditentukan' }}</td>
                                    <td class="px-6 py-3.5 text-center">
                                        @if ($activeTasks > 0)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-bold bg-amber-50 text-[#9A5B13] border border-amber-200 tabular-nums">
                                                {{ $activeTasks }} tugas aktif
                                            </span>
                                        @else
                                            <span class="text-[#7A818E] text-xs">— Tidak ada tugas —</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                        <a href="{{ route('mata-kuliah.show', $course->id) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-semibold text-xs transition-colors">
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">menu_book</span>
                                            <span>Buka Kelas</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-[#555C68] text-xs">
                                        Anda belum terdaftar di mata kuliah apa pun.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Riwayat Pengumpulan & Nilai Tugas (Mahasiswa) --}}
            <section class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E1D8] flex items-center justify-between bg-[#FAF9F6]">
                    <div>
                        <h2 class="font-editorial text-xl font-bold text-[#181A1F]">Riwayat Pengumpulan &amp; Nilai Saya</h2>
                        <p class="text-xs text-[#555C68] mt-0.5">Pantau status pengerjaan, nilai perolehan, dan umpan balik dari dosen.</p>
                    </div>
                    <a href="{{ route('submissions.index') }}"
                       class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md bg-white hover:bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] font-bold text-xs transition-colors">
                        <span>Semua Nilai</span>
                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-xs font-bold text-[#555C68]">
                            <tr>
                                <th class="px-6 py-3 text-left">Tugas &amp; Mata Kuliah</th>
                                <th class="px-6 py-3 text-left">Waktu Kumpul</th>
                                <th class="px-6 py-3 text-center">Ketepatan</th>
                                <th class="px-6 py-3 text-center">Nilai</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE4]">
                            @forelse ($recentSubmissions as $sub)
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="px-6 py-3.5">
                                        <p class="font-bold text-[#181A1F]">{{ $sub->assignment->title ?? 'Tugas' }}</p>
                                        <p class="text-xs text-[#555C68] font-medium">{{ $sub->assignment->course->name ?? '-' }} ({{ $sub->assignment->course->code ?? '-' }})</p>
                                    </td>
                                    <td class="px-6 py-3.5 text-xs text-[#555C68] font-medium tabular-nums">
                                        {{ $sub->submitted_at ? $sub->submitted_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                                    </td>
                                    <td class="px-6 py-3.5 text-center">
                                        @if ($sub->is_late)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold bg-amber-50 text-[#9A5B13] border border-amber-200">
                                                Terlambat
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                Tepat Waktu
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-center">
                                        @if ($sub->grade)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 tabular-nums">
                                                {{ $sub->grade->score }} / {{ $sub->assignment->max_score }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold bg-[#F7F6F2] text-[#555C68] border border-[#E4E1D8]">
                                                Menunggu Penilaian
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        <a href="{{ route('submissions.show', $sub->id) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] text-[#16324F] border border-[#DCD8CD] font-semibold text-xs transition-colors">
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">visibility</span>
                                            <span>Detail Jawaban</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-[#555C68] text-xs">
                                        Anda belum mengumpulkan tugas apa pun.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        @endif

    </div>

</x-layout>
