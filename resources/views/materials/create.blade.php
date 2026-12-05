<x-layout title="Tambah Materi">

    <div class="max-w-3xl space-y-6">

        <header class="border-b border-[#DCD8CD] pb-5">
            <a href="{{ route('mata-kuliah.show', $course->id) }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#555C68] hover:text-[#16324F] transition-colors mb-3">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                Kembali ke {{ $course->name }}
            </a>
            <p class="text-xs font-bold uppercase tracking-wider text-[#16324F] font-mono mb-1">{{ $course->code }} / MATERI</p>
            <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-[#181A1F]">Tambah Materi Baru</h1>
            <p class="text-xs sm:text-sm text-[#555C68] mt-1">Unggah file, tautan, atau konten teks untuk mata kuliah ini.</p>
        </header>

        <div class="bg-white rounded-lg border border-[#E4E1D8] p-6 sm:p-8">
            <form action="{{ route('materi.store', $course->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                {{-- Judul --}}
                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Judul Materi <span class="text-[#991B1B]">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}"
                           placeholder="Contoh: Pertemuan 1 – Pengantar Sistem Informasi"
                           class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F]
                                  focus:outline-none focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F]">
                    @error('title')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Deskripsi
                    </label>
                    <textarea id="description" name="description" rows="3"
                              placeholder="Deskripsi singkat isi materi…"
                              class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F]
                                     focus:outline-none focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F]">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tipe --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Tipe Materi <span class="text-[#991B1B]">*</span>
                    </label>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach(['file' => ['attach_file','Upload File'], 'link' => ['link','Tautan URL'], 'text' => ['article','Konten Teks']] as $val => [$icon, $label])
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="{{ $val }}"
                                       {{ old('type', 'file') === $val ? 'checked' : '' }}
                                       class="sr-only peer" onchange="toggleType()">
                                <div class="flex flex-col items-center gap-1.5 p-3.5 rounded-md border border-[#DCD8CD] bg-[#FAF9F6]
                                            peer-checked:border-[#16324F] peer-checked:bg-[#EFECE4] peer-checked:ring-1 peer-checked:ring-[#16324F]
                                            hover:border-[#16324F]/50 transition-colors text-center">
                                    <span class="material-symbols-outlined text-[#6B7280] peer-checked:text-[#16324F] text-2xl" aria-hidden="true">{{ $icon }}</span>
                                    <span class="text-xs font-bold text-[#181A1F]">{{ $label }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('type')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Upload File --}}
                <div id="section-file">
                    <label for="file" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        File <span class="text-[#991B1B]">*</span>
                        <span class="font-normal normal-case text-[#6B7280]">(PDF, PPT, PPTX, DOC, DOCX – maks. 20 MB)</span>
                    </label>
                    <input type="file" id="file" name="file"
                           class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] px-4 py-2.5 text-sm text-[#181A1F]
                                  file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0
                                  file:text-xs file:font-semibold file:bg-[#16324F] file:text-white
                                  hover:file:bg-[#0E2338] focus:outline-none">
                    @error('file')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- External URL --}}
                <div id="section-link" class="hidden">
                    <label for="external_url" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        URL Tautan <span class="text-[#991B1B]">*</span>
                    </label>
                    <input type="url" id="external_url" name="external_url"
                           value="{{ old('external_url') }}"
                           placeholder="https://drive.google.com/…"
                           class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F]
                                  focus:outline-none focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F]">
                    @error('external_url')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Teks konten (info saja — disimpan di description) --}}
                <div id="section-text" class="hidden">
                    <div class="p-3.5 bg-[#FAF9F6] border border-[#DCD8CD] rounded-md text-xs text-[#16324F] font-medium">
                        Untuk tipe teks, konten ditulis di kolom <strong>Deskripsi</strong> di atas.
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3 pt-4 border-t border-[#EFECE4]">
                    <a href="{{ route('mata-kuliah.show', $course->id) }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-md border border-[#DCD8CD]
                              bg-white text-[#181A1F] font-semibold text-sm hover:bg-[#EFECE4] transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[44px] rounded-md
                                   bg-[#16324F] text-white font-bold text-sm hover:bg-[#0E2338] transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">upload</span>
                        Simpan Materi
                    </button>
                </div>
            </form>
        </div>

    </div>

    <script>
        function toggleType() {
            const type = document.querySelector('input[name="type"]:checked')?.value;
            document.getElementById('section-file').classList.toggle('hidden', type !== 'file');
            document.getElementById('section-link').classList.toggle('hidden', type !== 'link');
            document.getElementById('section-text').classList.toggle('hidden', type !== 'text');
        }
        toggleType();
    </script>

</x-layout>
