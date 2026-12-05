<x-layout title="Tambah Tugas">

    @php $role = auth()->user()?->role ?? (app()->environment(['local', 'testing']) ? session('demo_role', 'mahasiswa') : 'mahasiswa'); @endphp

    <div class="max-w-3xl space-y-6">

        {{-- Header --}}
        <header class="border-b border-[#DCD8CD] pb-5">
            <a href="{{ route('mata-kuliah.show', ['course' => $course->id, 'tab' => 'tugas']) }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#555C68] hover:text-[#16324F] transition-colors mb-3">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                Kembali ke {{ $course->name }}
            </a>

            <p class="text-xs font-bold uppercase tracking-wider text-[#16324F] font-mono mb-1">
                {{ $course->code }} / TUGAS
            </p>
            <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-[#181A1F]">Tambah Tugas Baru</h1>
            <p class="text-xs sm:text-sm text-[#555C68] mt-1">Buat penugasan perkuliahan baru untuk mata kuliah {{ $course->name }}.</p>
        </header>

        @if (session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-[#991B1B] rounded-lg text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-lg border border-[#E4E1D8] p-6 sm:p-8">

            <form action="{{ route('tugas.store', $course->id) }}" method="POST" class="space-y-5">
                @csrf

                {{-- Judul --}}
                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Judul Tugas <span class="text-[#991B1B]">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}"
                           placeholder="Contoh: Tugas 1 – Analisis Studi Kasus"
                           class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F]
                                  focus:outline-none focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F]">
                    @error('title')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Instruksi --}}
                <div>
                    <label for="instructions" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                        Instruksi / Deskripsi
                    </label>
                    <textarea id="instructions" name="instructions" rows="5"
                              placeholder="Jelaskan detail tugas, referensi, dan format pengumpulan…"
                              class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F]
                                     focus:outline-none focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F]">{{ old('instructions') }}</textarea>
                    @error('instructions')
                        <p class="text-xs font-semibold text-[#991B1B] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tenggat & Nilai Maks --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="due_at" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                            Tenggat Waktu <span class="text-[#991B1B]">*</span>
                        </label>
                        <input type="datetime-local" id="due_at" name="due_at"
                               value="{{ old('due_at') }}"
                               class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F]
                                      focus:outline-none focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F]">
                        @error('due_at')
                            <p class="text-xs font-semibold text-[#991B1B] mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="max_score" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                            Nilai Maksimal <span class="text-[#991B1B]">*</span>
                        </label>
                        <input type="number" id="max_score" name="max_score"
                               value="{{ old('max_score', 100) }}" min="1" max="1000"
                               class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm tabular-nums text-[#181A1F]
                                      focus:outline-none focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F]">
                        @error('max_score')
                            <p class="text-xs font-semibold text-[#991B1B] mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Status & Allow Late --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#555C68] mb-2">
                            Status <span class="text-[#991B1B]">*</span>
                        </label>
                        <select id="status" name="status"
                                class="w-full rounded-md border border-[#DCD8CD] bg-[#F7F6F2] focus:bg-white px-4 py-2.5 text-sm text-[#181A1F]
                                       focus:outline-none focus:border-[#16324F] focus:ring-1 focus:ring-[#16324F]">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="draft"  {{ old('status') === 'draft'  ? 'selected' : '' }}>Draft</option>
                            <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>Ditutup</option>
                        </select>
                        @error('status')
                            <p class="text-xs font-semibold text-[#991B1B] mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-end pb-2">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="hidden" name="allow_late" value="0">
                            <input type="checkbox" id="allow_late" name="allow_late" value="1"
                                   {{ old('allow_late') ? 'checked' : '' }}
                                   class="w-4 h-4 rounded border-[#DCD8CD] text-[#16324F]
                                          focus:ring-[#16324F] cursor-pointer">
                            <span class="text-sm font-semibold text-[#181A1F]">
                                Izinkan pengumpulan terlambat
                            </span>
                        </label>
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
                                   bg-[#16324F] text-white font-bold text-sm
                                   hover:bg-[#0E2338] transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                        Simpan Tugas
                    </button>
                </div>

            </form>
        </div>

    </div>

</x-layout>
