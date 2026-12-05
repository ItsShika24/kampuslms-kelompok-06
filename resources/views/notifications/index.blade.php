<x-layout title="Notifikasi Saya">

    <div class="max-w-4xl mx-auto space-y-6">

        {{-- Header & Aksi Utama --}}
        <header class="border-b border-[#DCD8CD] pb-5 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-1.5 text-xs text-[#6B7280] font-semibold uppercase tracking-wider mb-2">
                    <span>Portal</span>
                    <span>/</span>
                    <span class="text-[#16324F]">Notifikasi</span>
                </nav>
                <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-[#181A1F] tracking-tight">
                    Notifikasi Perkuliahan
                </h1>
                <p class="text-xs sm:text-sm text-[#555C68] mt-1">
                    Pemberitahuan tugas baru, publikasi nilai, dan aktivitas perkuliahan terintegrasi.
                </p>
            </div>

            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.markAllAsRead') }}" class="shrink-0 self-start sm:self-auto">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2.5 min-h-[40px] rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] text-[#16324F] font-bold text-xs transition-colors border border-[#DCD8CD]">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">done_all</span>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </header>

        {{-- Filter Tab --}}
        <div class="inline-flex flex-wrap items-center gap-1 bg-[#FAF9F6] border border-[#DCD8CD] p-1 rounded-md text-xs font-semibold max-w-full">
            <a href="{{ route('notifications.index', ['filter' => 'all']) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded transition-colors {{ $filter !== 'unread' ? 'bg-[#16324F] text-white font-bold' : 'text-[#555C68] hover:text-[#181A1F]' }}">
                Semua Notifikasi
                <span class="px-2 py-0.5 rounded text-[11px] tabular-nums {{ $filter !== 'unread' ? 'bg-white/20 text-white' : 'bg-[#EFECE4] text-[#555C68]' }}">
                    {{ $notifications->total() }}
                </span>
            </a>

            <a href="{{ route('notifications.index', ['filter' => 'unread']) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded transition-colors {{ $filter === 'unread' ? 'bg-[#16324F] text-white font-bold' : 'text-[#555C68] hover:text-[#181A1F]' }}">
                Belum Dibaca
                @if ($unreadCount > 0)
                    <span class="px-2 py-0.5 rounded text-[11px] tabular-nums bg-[#991B1B] text-white font-bold">
                        {{ $unreadCount }}
                    </span>
                @endif
            </a>
        </div>

        {{-- Daftar Notifikasi --}}
        @if ($notifications->isEmpty())
            {{-- State Kosong --}}
            <div class="p-12 sm:p-16 text-center bg-white rounded-lg border border-[#E4E1D8] space-y-3">
                <span class="material-symbols-outlined text-4xl text-[#9CA3AF] inline-block" aria-hidden="true">
                    {{ $filter === 'unread' ? 'mark_email_read' : 'notifications_off' }}
                </span>
                <h3 class="font-editorial text-lg font-bold text-[#181A1F]">
                    {{ $filter === 'unread' ? 'Tidak Ada Notifikasi Belum Dibaca' : 'Belum Ada Notifikasi' }}
                </h3>
                <p class="text-xs text-[#555C68] max-w-sm mx-auto">
                    @if ($filter === 'unread')
                        Seluruh notifikasi telah Anda baca. Anda dapat meninjau riwayat notifikasi pada tab semua notifikasi.
                    @else
                        Anda belum memiliki notifikasi perkuliahan. Notifikasi akan otomatis muncul ketika dosen mempublikasikan tugas, pengumuman, atau memberikan nilai.
                    @endif
                </p>
                <div class="pt-2">
                    @if ($filter === 'unread')
                        <a href="{{ route('notifications.index', ['filter' => 'all']) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#EFECE4] hover:bg-[#E4E0D4] border border-[#DCD8CD] text-[#181A1F] font-semibold text-xs transition-colors">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">notifications</span>
                            Lihat Semua Notifikasi
                        </a>
                    @else
                        <a href="{{ route('mata-kuliah.index') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs transition-colors">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">menu_book</span>
                            Jelajahi Mata Kuliah
                        </a>
                    @endif
                </div>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($notifications as $notification)
                    @php
                        $data = $notification->data ?? [];
                        $isUnread = is_null($notification->read_at);
                        $type = $data['type'] ?? 'general';
                        $rawUrl = $data['url'] ?? null;
                        $url = null;

                        if ($rawUrl) {
                            $parsed = parse_url($rawUrl);
                            $path = $parsed['path'] ?? '';
                            $query = !empty($parsed['query']) ? '?' . $parsed['query'] : '';
                            $url = $path !== '' ? ($path . $query) : $rawUrl;
                        } elseif (!empty($data['assignment_id'])) {
                            $url = route('tugas.show', $data['assignment_id'], false);
                        } elseif (!empty($data['submission_id'])) {
                            $url = route('submissions.show', $data['submission_id'], false);
                        }

                        $iconBoxClass = match ($type) {
                            'grade_submitted' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            'announcement_created' => 'bg-amber-50 text-[#9A5B13] border-amber-200',
                            default => 'bg-[#EFECE4] text-[#16324F] border-[#DCD8CD]',
                        };
                        $iconName = match ($type) {
                            'grade_submitted' => 'verified',
                            'announcement_created' => 'campaign',
                            default => 'assignment',
                        };
                    @endphp

                    <div class="p-4 sm:p-5 rounded-lg border transition-colors {{ $isUnread ? 'bg-[#FAF9F6] border-[#DCD8CD] border-l-4 border-l-[#16324F]' : 'bg-white border-[#E4E1D8]' }}">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                {{-- Ikon Jenis Notifikasi --}}
                                <div class="w-9 h-9 rounded-md border flex items-center justify-center shrink-0 mt-0.5 {{ $iconBoxClass }}">
                                    <span class="material-symbols-outlined text-[19px]" aria-hidden="true">{{ $iconName }}</span>
                                </div>

                                {{-- Teks Konten --}}
                                <div class="space-y-1 min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        @if (!empty($data['course_name']))
                                            <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-[#EFECE4] text-[#16324F] border border-[#DCD8CD] break-words max-w-full">
                                                {{ $data['course_name'] }}
                                            </span>
                                        @endif
                                        @if ($isUnread)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-[#991B1B] border border-rose-200">
                                                Baru
                                            </span>
                                        @endif
                                        <span class="text-xs text-[#6B7280] font-medium">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    <p class="text-sm font-bold text-[#181A1F] break-words">
                                        {{ $data['title'] ?? ($data['assignment_title'] ?? 'Pemberitahuan Sistem') }}
                                    </p>

                                    <p class="text-xs text-[#555C68] leading-relaxed break-words">
                                        {{ $data['message'] ?? 'Ada pembaruan pada aktivitas perkuliahan Anda.' }}
                                    </p>

                                    @if (!empty($data['due_at']))
                                        <p class="text-[11px] text-[#9A5B13] font-semibold pt-1 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">schedule</span>
                                            Tenggat Waktu: {{ $data['due_at'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            {{-- Aksi / Tombol --}}
                            <div class="flex items-center gap-1.5 shrink-0 self-end sm:self-start">
                                @if ($url)
                                    <a href="{{ $url }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-xs font-semibold bg-[#EFECE4] hover:bg-[#E4E0D4] border border-[#DCD8CD] text-[#16324F] transition-colors whitespace-nowrap">
                                        <span>Buka</span>
                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                                    </a>
                                @endif

                                @if ($isUnread)
                                    <form method="POST" action="{{ route('notifications.markAsRead', $notification->id) }}">
                                        @csrf
                                        <button type="submit"
                                                title="Tandai Sudah Dibaca"
                                                aria-label="Tandai Sudah Dibaca"
                                                class="p-1.5 rounded-md border border-[#DCD8CD] bg-white text-[#555C68] hover:text-[#16324F] hover:bg-[#EFECE4] transition-colors">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">done</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                @if ($notifications->hasPages())
                    <div class="pt-4">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>
        @endif

    </div>

</x-layout>
