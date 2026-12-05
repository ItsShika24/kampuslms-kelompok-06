<x-layout title="Mata Kuliah">

    <div class="space-y-6">

        {{-- Header Halaman --}}
        <header class="border-b border-[#DCD8CD] pb-5 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-1.5 text-xs text-[#6B7280] font-semibold uppercase tracking-wider mb-2">
                    <span>Akademik</span>
                    <span>/</span>
                    <span class="text-[#16324F]">Mata Kuliah</span>
                </nav>
                <h1 class="font-editorial text-2xl sm:text-3xl font-bold tracking-tight text-[#181A1F]">
                    Katalog &amp; Manajemen Mata Kuliah
                </h1>
                <p class="text-xs sm:text-sm text-[#555C68] mt-1">
                    Eksplorasi silabus, jadwal kurikulum, materi ajar, dan tugas perkuliahan terdaftar.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center px-3 py-1.5 rounded-md bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] text-xs font-semibold">
                    Semester Ganjil 2026/2027
                </span>

                @can('create', \App\Models\Course::class)
                    <a href="{{ route('mata-kuliah.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                        Tambah Mata Kuliah
                    </a>
                @endcan
            </div>
        </header>

        {{-- Ringkasan Metrik Ledger --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[#EFECE4]">
            <div class="p-5">
                <p class="text-[11px] font-bold text-[#6B7280] uppercase tracking-wider">Total Mata Kuliah</p>
                <p class="font-editorial text-3xl font-bold tabular-nums text-[#181A1F] mt-1">{{ $courses->total() }}</p>
                <p class="text-xs text-[#555C68] mt-0.5">Sesuai hak akses akun</p>
            </div>

            <div class="p-5">
                <p class="text-[11px] font-bold text-[#6B7280] uppercase tracking-wider">Total SKS (Halaman Ini)</p>
                <p class="font-editorial text-3xl font-bold tabular-nums text-[#181A1F] mt-1">{{ $courses->sum('sks') }}</p>
                <p class="text-xs text-[#555C68] mt-0.5">Dari {{ $courses->count() }} mata kuliah tampil</p>
            </div>

            <div class="p-5">
                <p class="text-[11px] font-bold text-[#6B7280] uppercase tracking-wider">Periode Akademik</p>
                <p class="font-editorial text-3xl font-bold text-[#16324F] mt-1">Ganjil</p>
                <p class="text-xs text-[#555C68] mt-0.5">Tahun Ajaran 2026/2027</p>
            </div>
        </div>

        {{-- Filter & Pencarian (State disimpan di Query String) --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] p-4">
            <form method="GET" action="{{ route('mata-kuliah.index') }}" class="flex flex-col md:flex-row items-center gap-3">
                <div class="flex-1 w-full relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-[#6B7280]">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari berdasarkan kode atau nama mata kuliah..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                    >
                </div>

                <div class="w-full md:w-48">
                    <select
                        name="status"
                        class="w-full py-2.5 px-3 rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                    >
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[42px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white text-xs font-bold transition-colors w-full md:w-auto"
                    >
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">filter_alt</span>
                        Terapkan Filter
                    </button>

                    @if (request()->hasAny(['q', 'status']) && (request('q') || request('status')))
                        <a
                            href="{{ route('mata-kuliah.index') }}"
                            class="inline-flex items-center justify-center px-4 py-2.5 min-h-[42px] rounded-md border border-[#DCD8CD] bg-white text-[#555C68] text-xs font-semibold hover:bg-[#EFECE4] transition-colors w-full md:w-auto"
                            title="Reset filter"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Data Mata Kuliah --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E4E1D8] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="font-editorial text-lg font-bold text-[#181A1F]">
                        Daftar Mata Kuliah
                    </h2>
                    <p class="text-xs text-[#555C68] mt-0.5">
                        Menampilkan data mata kuliah terdaftar (15 per halaman).
                    </p>
                </div>

                @if (request('q') || request('status'))
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] self-start sm:self-auto">
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">tune</span>
                        Filter Aktif
                    </span>
                @endif
            </div>

            @if ($courses->isEmpty())
                <div class="p-12 sm:p-16 text-center">
                    <span class="material-symbols-outlined text-4xl text-[#9CA3AF] mb-3 inline-block" aria-hidden="true">
                        {{ (request('q') || request('status')) ? 'search_off' : 'menu_book' }}
                    </span>
                    <h3 class="font-editorial text-lg font-bold text-[#181A1F]">
                        {{ (request('q') || request('status')) ? 'Tidak ada mata kuliah yang cocok' : 'Belum ada mata kuliah tersedia' }}
                    </h3>
                    <p class="text-xs text-[#555C68] mt-1 max-w-sm mx-auto">
                        @if (request('q') || request('status'))
                            Coba ubah kata kunci pencarian atau atur ulang filter yang sedang aktif.
                        @else
                            Belum ada mata kuliah yang terdaftar atau diikuti oleh akun Anda saat ini.
                        @endif
                    </p>
                    <div class="mt-5 flex flex-wrap items-center justify-center gap-2">
                        @if (request('q') || request('status'))
                            <a href="{{ route('mata-kuliah.index') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] border border-[#DCD8CD] text-[#181A1F] font-semibold text-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
                                Atur Ulang Filter
                            </a>
                        @endif
                        @can('create', \App\Models\Course::class)
                            <a href="{{ route('mata-kuliah.create') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                                Tambah Mata Kuliah Pertama
                            </a>
                        @endcan
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-[11px] font-bold text-[#555C68] uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3 text-left">Kode</th>
                                <th class="px-6 py-3 text-left">Mata Kuliah</th>
                                <th class="px-6 py-3 text-center">SKS</th>
                                <th class="px-6 py-3 text-left">Dosen Pengampu</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="px-6 py-3 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE4]">
                            @foreach ($courses as $course)
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-mono px-2 py-0.5 rounded bg-[#EFECE4] border border-[#DCD8CD] text-[#16324F] font-bold text-xs">
                                            {{ $course->code }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-bold text-[#181A1F] break-words max-w-xs sm:max-w-sm">
                                            {{ $course->name }}
                                        </p>
                                        @if ($course->description)
                                            <p class="text-xs text-[#6B7280] mt-0.5 line-clamp-1 max-w-xs sm:max-w-sm">
                                                {{ Str::limit($course->description, 65) }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-center font-bold tabular-nums text-[#181A1F] whitespace-nowrap">
                                        {{ $course->sks }}
                                    </td>

                                    <td class="px-6 py-4 text-[#555C68] text-xs font-medium break-words max-w-[180px]">
                                        {{ $course->lecturer?->name ?? 'Belum Ditentukan' }}
                                    </td>

                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        @php
                                            $statusBadges = [
                                                'active'   => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                                'draft'    => 'bg-amber-50 text-[#9A5B13] border-amber-200',
                                                'archived' => 'bg-[#EFECE4] text-[#555C68] border-[#DCD8CD]',
                                            ];
                                            $statusLabels = [
                                                'active'   => 'Aktif',
                                                'draft'    => 'Draft',
                                                'archived' => 'Diarsipkan',
                                            ];
                                        @endphp
                                        <span class="inline-flex px-2.5 py-0.5 rounded text-xs font-bold border {{ $statusBadges[$course->status] ?? 'bg-[#EFECE4] text-[#555C68] border-[#DCD8CD]' }}">
                                            {{ $statusLabels[$course->status] ?? ucfirst($course->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5 flex-nowrap">
                                            <a href="{{ route('mata-kuliah.show', $course->id) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] text-[#16324F] border border-[#DCD8CD] font-semibold text-xs transition-colors whitespace-nowrap shrink-0">
                                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">visibility</span>
                                                Detail
                                            </a>

                                            @can('update', $course)
                                                <a href="{{ route('mata-kuliah.edit', $course->id) }}"
                                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-white hover:bg-[#F7F6F2] text-[#9A5B13] border border-[#DCD8CD] font-semibold text-xs transition-colors whitespace-nowrap shrink-0">
                                                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">edit</span>
                                                    Edit
                                                </a>
                                            @endcan

                                            @can('delete', $course)
                                                <form action="{{ route('mata-kuliah.destroy', $course->id) }}"
                                                      method="POST"
                                                      class="inline-flex shrink-0"
                                                      onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-rose-50 hover:bg-rose-100 text-[#991B1B] border border-rose-200 font-semibold text-xs transition-colors whitespace-nowrap shrink-0">
                                                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">delete</span>
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Pagination --}}
            @if ($courses->hasPages())
                <div class="px-6 py-4 border-t border-[#E4E1D8] bg-[#FAF9F6]">
                    {{ $courses->links() }}
                </div>
            @endif
        </div>

    </div>

</x-layout>
