<x-layout title="Edit Pengguna">

    <div class="max-w-3xl space-y-6">

        {{-- Header halaman untuk form edit pengguna. --}}
        <header class="border-b border-[#DCD8CD] pb-5">
            <nav class="flex items-center gap-1.5 text-xs text-[#6B7280] font-semibold uppercase tracking-wider mb-2">
                <a href="{{ route('pengguna.index') }}" class="hover:text-[#16324F] transition-colors">Administrasi / Pengguna</a>
                <span>/</span>
                <span class="text-[#16324F]">Edit</span>
            </nav>

            <h1 class="font-editorial text-2xl sm:text-3xl font-bold tracking-tight text-[#181A1F]">
                Edit Pengguna
            </h1>

            <p class="text-xs sm:text-sm text-[#555C68] mt-1">
                Perbarui informasi akun pengguna yang terdaftar dalam sistem.
            </p>
        </header>

        {{-- Form digunakan untuk memperbarui data pengguna. --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] p-6 sm:p-8">

            <form action="{{ route('pengguna.update', $user->id) }}" method="POST" novalidate class="space-y-5">

                @csrf
                @method('PUT')

                {{-- Input nama pengguna. --}}
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Nama
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                        placeholder="Masukkan nama pengguna"
                    >

                    @error('name')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Input email pengguna. --}}
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                        placeholder="Contoh: pengguna@kampuslms.test"
                    >

                    @error('email')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    {{-- Input NIM/NIP pengguna. --}}
                    <div>
                        <label for="nim_nip" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                            NIM/NIP
                        </label>

                        <input
                            type="text"
                            id="nim_nip"
                            name="nim_nip"
                            value="{{ old('nim_nip', $user->nim_nip) }}"
                            class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm font-mono text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                            placeholder="Masukkan NIM atau NIP"
                        >

                        @error('nim_nip')
                            <p class="text-xs font-semibold text-[#991B1B] mt-1.5">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Pilihan role pengguna. --}}
                    <div>
                        <label for="role" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                            Role
                        </label>

                        <select
                            id="role"
                            name="role"
                            class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                        >
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>

                            <option value="dosen" {{ old('role', $user->role) == 'dosen' ? 'selected' : '' }}>
                                Dosen
                            </option>

                            <option value="mahasiswa" {{ old('role', $user->role) == 'mahasiswa' ? 'selected' : '' }}>
                                Mahasiswa
                            </option>
                        </select>

                        @error('role')
                            <p class="text-xs font-semibold text-[#991B1B] mt-1.5">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- Input password baru pengguna (opsional saat edit). --}}
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Password Baru <span class="font-normal normal-case text-[#6B7280]">(Kosongkan jika tidak ingin mengubah)</span>
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                        placeholder="Minimal 8 karakter"
                    >

                    @error('password')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Tombol aksi form. --}}
                <div class="flex items-center gap-3 pt-4 border-t border-[#EFECE4]">
                    <a
                        href="{{ route('pengguna.index') }}"
                        class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-md border border-[#DCD8CD] bg-white text-[#181A1F] font-semibold text-sm hover:bg-[#EFECE4] transition-colors"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-sm transition-colors"
                    >
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>

    </div>

</x-layout>
