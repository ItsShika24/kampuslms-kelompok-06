<x-layout title="Tambah Mata Kuliah">

    <div class="max-w-3xl space-y-6">

        {{-- Header halaman untuk form tambah mata kuliah. --}}
        <header class="border-b border-[#DCD8CD] pb-5">
            <nav class="flex items-center gap-1.5 text-xs text-[#6B7280] font-semibold uppercase tracking-wider mb-2">
                <a href="{{ route('mata-kuliah.index') }}" class="hover:text-[#16324F] transition-colors">Akademik / Mata Kuliah</a>
                <span>/</span>
                <span class="text-[#16324F]">Tambah</span>
            </nav>

            <h1 class="font-editorial text-2xl sm:text-3xl font-bold tracking-tight text-[#181A1F]">
                Tambah Mata Kuliah
            </h1>

            <p class="text-xs sm:text-sm text-[#555C68] mt-1">
                Tambahkan informasi mata kuliah baru ke dalam sistem kurikulum.
            </p>
        </header>

        {{-- Form digunakan untuk memasukkan data mata kuliah baru. --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] p-6 sm:p-8">

            <form action="{{ route('mata-kuliah.store') }}" method="POST" novalidate class="space-y-5">

                @csrf

                {{-- Input kode mata kuliah. --}}
                <div>
                    <label for="code" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Kode Mata Kuliah
                    </label>

                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code') }}"
                        class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none font-mono"
                        placeholder="Contoh: SI301"
                    >

                    @error('code')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Input nama mata kuliah. --}}
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Nama Mata Kuliah
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                        placeholder="Contoh: Sistem Informasi Manajemen"
                    >

                    @error('name')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Input deskripsi mata kuliah. --}}
                <div>
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Deskripsi
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                        placeholder="Masukkan deskripsi mata kuliah"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    {{-- Input jumlah SKS. --}}
                    <div>
                        <label for="sks" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                            SKS
                        </label>

                        <input
                            type="number"
                            id="sks"
                            name="sks"
                            value="{{ old('sks') }}"
                            min="1"
                            max="6"
                            class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm tabular-nums text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                            placeholder="Contoh: 3"
                        >

                        @error('sks')
                            <p class="text-xs font-semibold text-[#991B1B] mt-1.5">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Pilihan status mata kuliah. --}}
                    <div>
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                            Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                        >
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>
                                Diarsipkan
                            </option>
                        </select>

                        @error('status')
                            <p class="text-xs font-semibold text-[#991B1B] mt-1.5">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- Pilihan dosen pengampu. --}}
                <div>
                    <label for="lecturer_id" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Dosen Pengampu
                    </label>

                    <select
                        id="lecturer_id"
                        name="lecturer_id"
                        class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
                    >
                        <option value="">-- Pilih Dosen --</option>

                        @foreach ($lecturers as $lecturer)
                            <option
                                value="{{ $lecturer->id }}"
                                {{ old('lecturer_id') == $lecturer->id ? 'selected' : '' }}
                            >
                                {{ $lecturer->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('lecturer_id')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Tombol aksi form. --}}
                <div class="flex items-center gap-3 pt-4 border-t border-[#EFECE4]">
                    <a
                        href="{{ route('mata-kuliah.index') }}"
                        class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-md border border-[#DCD8CD] bg-white text-[#181A1F] font-semibold text-sm hover:bg-[#EFECE4] transition-colors"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-sm transition-colors"
                    >
                        Simpan Mata Kuliah
                    </button>
                </div>

            </form>

        </div>

    </div>

</x-layout>
