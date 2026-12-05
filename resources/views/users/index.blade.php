<x-layout title="Pengguna">

    <div class="space-y-6">

        {{-- Header Halaman --}}
        <header class="border-b border-[#DCD8CD] pb-5 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-1.5 text-xs text-[#6B7280] font-semibold uppercase tracking-wider mb-2">
                    <span>Administrasi</span>
                    <span>/</span>
                    <span class="text-[#16324F]">Pengguna</span>
                </nav>
                <h1 class="font-editorial text-2xl sm:text-3xl font-bold tracking-tight text-[#181A1F]">
                    Manajemen Akun Pengguna
                </h1>
                <p class="text-xs sm:text-sm text-[#555C68] mt-1">
                    Kelola data administrator, dosen pengajar, dan mahasiswa aktif dalam sistem EduKampus.
                </p>
            </div>

            @if (auth()->user()?->role === 'admin' || (app()->environment(['local', 'testing']) && session('demo_role') === 'admin'))
                <a href="{{ route('pengguna.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors shrink-0 self-start md:self-auto">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
                    Tambah Pengguna
                </a>
            @endif
        </header>

        {{-- Ringkasan Jumlah Pengguna (Ledger Strip) --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[#EFECE4]">
            <div class="p-5">
                <p class="text-[11px] font-bold text-[#6B7280] uppercase tracking-wider">Total Pengguna</p>
                <p class="font-editorial text-3xl font-bold tabular-nums text-[#181A1F] mt-1">{{ $users->total() }}</p>
                <p class="text-xs text-[#555C68] mt-0.5">Semua entitas terdaftar</p>
            </div>

            <div class="p-5">
                <p class="text-[11px] font-bold text-[#6B7280] uppercase tracking-wider">Dosen (Halaman Ini)</p>
                <p class="font-editorial text-3xl font-bold tabular-nums text-[#9A5B13] mt-1">{{ $users->where('role', 'dosen')->count() }}</p>
                <p class="text-xs text-[#555C68] mt-0.5">Tenaga pengajar</p>
            </div>

            <div class="p-5">
                <p class="text-[11px] font-bold text-[#6B7280] uppercase tracking-wider">Mahasiswa (Halaman Ini)</p>
                <p class="font-editorial text-3xl font-bold tabular-nums text-emerald-800 mt-1">{{ $users->where('role', 'mahasiswa')->count() }}</p>
                <p class="text-xs text-[#555C68] mt-0.5">Peserta aktif</p>
            </div>
        </div>

        {{-- Filter & Pencarian Pengguna --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] p-4">
            <form method="GET" action="{{ route('pengguna.index') }}" class="flex flex-col md:flex-row items-center gap-3">
                <div class="flex-1 w-full relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-[#6B7280]">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari berdasarkan nama, email, atau NIM/NIP..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                    >
                </div>

                <div class="w-full md:w-48">
                    <select
                        name="role"
                        class="w-full py-2.5 px-3 rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                    >
                        <option value="">Semua Peran</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="dosen" {{ request('role') === 'dosen' ? 'selected' : '' }}>Dosen</option>
                        <option value="mahasiswa" {{ request('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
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

                    @if (request()->hasAny(['q', 'role']) && (request('q') || request('role')))
                        <a
                            href="{{ route('pengguna.index') }}"
                            class="inline-flex items-center justify-center px-4 py-2.5 min-h-[42px] rounded-md border border-[#DCD8CD] bg-white text-[#555C68] text-xs font-semibold hover:bg-[#EFECE4] transition-colors w-full md:w-auto"
                            title="Reset filter"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Data Pengguna --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E4E1D8] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="font-editorial text-lg font-bold text-[#181A1F]">
                        Daftar Pengguna
                    </h2>
                    <p class="text-xs text-[#555C68] mt-0.5">
                        Menampilkan seluruh akun yang terdaftar dalam sistem (15 per halaman).
                    </p>
                </div>

                @if (request('q') || request('role'))
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] self-start sm:self-auto">
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">tune</span>
                        Filter Aktif
                    </span>
                @endif
            </div>

            @if ($users->isEmpty())
                <div class="p-12 sm:p-16 text-center">
                    <span class="material-symbols-outlined text-4xl text-[#9CA3AF] mb-3 inline-block" aria-hidden="true">
                        {{ (request('q') || request('role')) ? 'person_off' : 'group_off' }}
                    </span>
                    <h3 class="font-editorial text-lg font-bold text-[#181A1F]">
                        {{ (request('q') || request('role')) ? 'Tidak ada pengguna yang cocok' : 'Belum ada pengguna terdaftar' }}
                    </h3>
                    <p class="text-xs text-[#555C68] mt-1 max-w-sm mx-auto">
                        @if (request('q') || request('role'))
                            Coba ubah kata kunci pencarian atau atur ulang filter peran yang dipilih.
                        @else
                            Belum ada akun pengguna terdaftar di dalam sistem.
                        @endif
                    </p>
                    <div class="mt-5 flex flex-wrap items-center justify-center gap-2">
                        @if (request('q') || request('role'))
                            <a href="{{ route('pengguna.index') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] border border-[#DCD8CD] text-[#181A1F] font-semibold text-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
                                Atur Ulang Filter
                            </a>
                        @elseif (auth()->user()?->role === 'admin' || (app()->environment(['local', 'testing']) && session('demo_role') === 'admin'))
                            <a href="{{ route('pengguna.create') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">person_add</span>
                                Tambah Pengguna
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F7F6F2] border-b border-[#E4E1D8] text-[11px] font-bold text-[#555C68] uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3 text-left">Nama</th>
                                <th class="px-6 py-3 text-left">Email</th>
                                <th class="px-6 py-3 text-left">NIM / NIP</th>
                                <th class="px-6 py-3 text-center">Peran</th>
                                <th class="px-6 py-3 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE4]">
                            @foreach ($users as $user)
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="px-6 py-4 font-bold text-[#181A1F] break-words max-w-xs">
                                        {{ $user->name }}
                                    </td>
                                    <td class="px-6 py-4 text-[#555C68] text-xs font-mono break-all">
                                        {{ $user->email }}
                                    </td>
                                    <td class="px-6 py-4 text-[#555C68] text-xs font-mono whitespace-nowrap">
                                        {{ $user->nim_nip ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        @php
                                            $roleBadges = [
                                                'admin'     => 'bg-rose-50 text-[#991B1B] border-rose-200',
                                                'dosen'     => 'bg-amber-50 text-[#9A5B13] border-amber-200',
                                                'mahasiswa' => 'bg-[#EFECE4] text-[#16324F] border-[#DCD8CD]',
                                            ];
                                        @endphp
                                        <span class="inline-flex px-2.5 py-0.5 rounded border text-xs font-bold {{ $roleBadges[$user->role] ?? 'bg-[#EFECE4] text-[#555C68] border-[#DCD8CD]' }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5 flex-nowrap">
                                            <a href="{{ route('pengguna.edit', $user->id) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-white hover:bg-[#FAF9F6] text-[#9A5B13] font-semibold text-xs transition-colors border border-[#DCD8CD] whitespace-nowrap shrink-0">
                                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">edit</span>
                                                Edit
                                            </a>

                                            <form action="{{ route('pengguna.destroy', $user->id) }}"
                                                  method="POST"
                                                  class="inline-flex shrink-0"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-rose-50 text-[#991B1B] font-semibold text-xs hover:bg-rose-100 transition-colors border border-rose-200 whitespace-nowrap shrink-0">
                                                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">delete</span>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Pagination --}}
            @if ($users->hasPages())
                <div class="px-6 py-4 border-t border-[#E4E1D8] bg-[#FAF9F6]">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

    </div>

</x-layout>
