<x-layout title="Edit Mata Kuliah">

    <div class="max-w-3xl space-y-6">

        {{-- Header halaman untuk form edit mata kuliah. --}}
        <header class="border-b border-[#DCD8CD] pb-5">
            <nav class="flex items-center gap-1.5 text-xs text-[#6B7280] font-semibold uppercase tracking-wider mb-2">
                <a href="{{ route('mata-kuliah.index') }}" class="hover:text-[#16324F] transition-colors">Akademik / Mata Kuliah</a>
                <span>/</span>
                <span class="text-[#16324F]">Edit</span>
            </nav>

            <h1 class="font-editorial text-2xl sm:text-3xl font-bold tracking-tight text-[#181A1F]">
                Edit Mata Kuliah
            </h1>

            <p class="text-xs sm:text-sm text-[#555C68] mt-1">
                Perbarui informasi mata kuliah yang tersedia di kurikulum.
            </p>
        </header>

        {{-- Form digunakan untuk memperbarui data mata kuliah. --}}
        <div class="bg-white rounded-lg border border-[#E4E1D8] p-6 sm:p-8">

            <form
                action="{{ route('mata-kuliah.update', $course->id) }}"
                method="POST"
                novalidate
                class="space-y-5"
            >

                @csrf
                @method('PUT')

                {{-- Input kode mata kuliah. --}}
                <div>
                    <label for="code" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Kode Mata Kuliah
                    </label>

                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code', $course->code) }}"
                        class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm font-mono text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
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
                        value="{{ old('name', $course->name) }}"
                        class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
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
                    >{{ old('description', $course->description) }}</textarea>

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
                            value="{{ old('sks', $course->sks) }}"
                            min="1"
                            max="6"
                            class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm tabular-nums text-[#181A1F] focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F] focus:outline-none"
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
                            <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="active" {{ old('status', $course->status) == 'active' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="archived" {{ old('status', $course->status) == 'archived' ? 'selected' : '' }}>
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
                                {{ old('lecturer_id', $course->lecturer_id) == $lecturer->id ? 'selected' : '' }}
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
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>

    </div>

</x-layout>
