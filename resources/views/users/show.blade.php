<x-layout title="Detail Pengguna">

    <div class="max-w-3xl space-y-6">

        {{-- Header halaman untuk menampilkan detail pengguna. --}}
        <header class="border-b border-[#DCD8CD] pb-5">
            <nav class="flex items-center gap-1.5 text-xs text-[#6B7280] font-semibold uppercase tracking-wider mb-2">
                <a href="{{ route('pengguna.index') }}" class="hover:text-[#16324F] transition-colors">Administrasi / Pengguna</a>
                <span>/</span>
                <span class="text-[#16324F]">Detail</span>
            </nav>

            <h1 class="font-editorial text-2xl sm:text-3xl font-bold tracking-tight text-[#181A1F]">
                Detail Pengguna
            </h1>

            <p class="text-xs sm:text-sm text-[#555C68] mt-1">
                Informasi pengguna yang terdaftar dalam sistem.
            </p>
        </header>

        {{-- Informasi detail pengguna ditampilkan dalam lembar ledger. --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] overflow-hidden">

            <div class="divide-y divide-[#EFECE4]">

                <div class="px-6 py-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#6B7280]">
                        Nama
                    </p>
                    <p class="font-editorial text-lg font-bold text-[#181A1F] mt-1">
                        {{ $user->name }}
                    </p>
                </div>

                <div class="px-6 py-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#6B7280]">
                        Email
                    </p>
                    <p class="text-sm font-mono font-semibold text-[#181A1F] mt-1">
                        {{ $user->email }}
                    </p>
                </div>

                <div class="px-6 py-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#6B7280]">
                        NIM/NIP
                    </p>
                    <p class="text-sm font-mono font-semibold text-[#181A1F] mt-1">
                        {{ $user->nim_nip ?? '-' }}
                    </p>
                </div>

                <div class="px-6 py-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#6B7280]">
                        Role
                    </p>
                    <div class="mt-1.5">
                        <span class="inline-flex px-2.5 py-0.5 rounded border border-[#DCD8CD] bg-[#EFECE4] text-xs font-bold text-[#16324F]">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>

            </div>

            {{-- Tombol kembali ke daftar pengguna. --}}
            <div class="px-6 py-4 bg-[#FAF9F6] border-t border-[#E4E1D8]">
                <a
                    href="{{ route('pengguna.index') }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 min-h-[42px] rounded-md border border-[#DCD8CD] bg-white text-[#181A1F] font-semibold text-xs hover:bg-[#EFECE4] transition-colors"
                >
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    Kembali ke Daftar Pengguna
                </a>
            </div>

        </div>

    </div>

</x-layout>
