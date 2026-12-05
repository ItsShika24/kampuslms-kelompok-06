<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'EduKampus' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400&family=Crimson+Pro:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    />

    {{-- Alpine.js untuk tab switcher dan komponen interaktif --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="min-h-screen flex bg-[#F7F6F2] text-[#181A1F] antialiased selection:bg-[#16324F] selection:text-white overflow-x-clip">

    @php
        $headerUser = $headerUser ?? null;
        $demoRole = $demoRole ?? 'guest';
        $unreadNotifCount = $unreadNotifCount ?? 0;
        $recentNotifications = $recentNotifications ?? collect();

        $avatarColors = [
            'admin'     => 'bg-[#7C2D12] text-white',
            'dosen'     => 'bg-[#9A5B13] text-white',
            'mahasiswa' => 'bg-[#16324F] text-white',
            'guest'     => 'bg-stone-600 text-white',
        ];

        $avatarBg = $avatarColors[$demoRole] ?? 'bg-[#16324F] text-white';
        $initial = $headerUser ? strtoupper(substr($headerUser->name, 0, 1)) : 'G';
    @endphp

    {{-- ============================================================
         SIDEBAR INSTITUSIONAL DESKTOP (Terstruktur & Berkelompok)
         ============================================================ --}}
    <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 bg-[#EFECE4] border-r border-[#DCD8CD] sticky top-0 h-screen" aria-label="Navigasi Samping">
        {{-- Identitas Institusi --}}
        <div class="h-16 px-5 flex items-center border-b border-[#DCD8CD]">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] rounded">
                <div class="w-8 h-8 rounded bg-[#16324F] text-white flex items-center justify-center font-editorial font-bold text-lg shrink-0">
                    E
                </div>
                <div class="leading-tight">
                    <span class="font-editorial font-bold text-lg text-[#181A1F] tracking-tight block">EduKampus</span>
                    <span class="text-[11px] text-[#555C68] block">Portal Akademik</span>
                </div>
            </a>
        </div>

        {{-- Daftar Menu Terkelompok --}}
        <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-6" aria-label="Menu Utama">
            <div>
                <p class="px-3 mb-2 text-[11px] font-bold text-[#555C68]">Akademik</p>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-2.5 px-3 py-2.5 min-h-[40px] rounded-md text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]
                              {{ request()->routeIs('dashboard')
                                  ? 'bg-white text-[#16324F] font-bold border-l-[3px] border-[#16324F] pl-[9px]'
                                  : 'text-[#3A404A] hover:bg-[#E7E3D9] hover:text-[#181A1F]' }}">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('mata-kuliah.index') }}"
                       class="flex items-center gap-2.5 px-3 py-2.5 min-h-[40px] rounded-md text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]
                              {{ request()->routeIs('mata-kuliah.*') || request()->routeIs('courses.*')
                                  ? 'bg-white text-[#16324F] font-bold border-l-[3px] border-[#16324F] pl-[9px]'
                                  : 'text-[#3A404A] hover:bg-[#E7E3D9] hover:text-[#181A1F]' }}">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">menu_book</span>
                        <span>Mata Kuliah</span>
                    </a>
                </div>
            </div>

            @auth
                <div>
                    <p class="px-3 mb-2 text-[11px] font-bold text-[#555C68]">Evaluasi &amp; Aktivitas</p>
                    <div class="space-y-1">
                        <a href="{{ route('submissions.index') }}"
                           class="flex items-center gap-2.5 px-3 py-2.5 min-h-[40px] rounded-md text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]
                                  {{ request()->routeIs('submissions.*') || request()->routeIs('pengumpulan.*')
                                      ? 'bg-white text-[#16324F] font-bold border-l-[3px] border-[#16324F] pl-[9px]'
                                      : 'text-[#3A404A] hover:bg-[#E7E3D9] hover:text-[#181A1F]' }}">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">assignment_turned_in</span>
                            <span>{{ $demoRole === 'mahasiswa' ? 'Tugas Saya' : 'Penilaian Tugas' }}</span>
                        </a>

                        <a href="{{ route('grades.index') }}"
                           class="flex items-center gap-2.5 px-3 py-2.5 min-h-[40px] rounded-md text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]
                                  {{ request()->routeIs('grades.*')
                                      ? 'bg-white text-[#16324F] font-bold border-l-[3px] border-[#16324F] pl-[9px]'
                                      : 'text-[#3A404A] hover:bg-[#E7E3D9] hover:text-[#181A1F]' }}">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">workspace_premium</span>
                            <span>Rekap Nilai</span>
                        </a>

                        <a href="{{ route('notifications.index') }}"
                           class="flex items-center justify-between px-3 py-2.5 min-h-[40px] rounded-md text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]
                                  {{ request()->routeIs('notifications.*')
                                      ? 'bg-white text-[#16324F] font-bold border-l-[3px] border-[#16324F] pl-[9px]'
                                      : 'text-[#3A404A] hover:bg-[#E7E3D9] hover:text-[#181A1F]' }}">
                            <span class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">notifications</span>
                                <span>Notifikasi</span>
                            </span>
                            @if ($unreadNotifCount > 0)
                                <span class="px-1.5 py-0.5 rounded text-[11px] font-bold bg-[#9A5B13] text-white tabular-nums">
                                    {{ $unreadNotifCount > 99 ? '99+' : $unreadNotifCount }}
                                </span>
                            @endif
                        </a>
                    </div>
                </div>
            @endauth

            <div>
                <p class="px-3 mb-2 text-[11px] font-bold text-[#555C68]">{{ $headerUser && $demoRole === 'admin' ? 'Administrasi & Info' : 'Informasi' }}</p>
                <div class="space-y-1">
                    @if ($headerUser && $demoRole === 'admin')
                        <a href="{{ route('pengguna.index') }}"
                           class="flex items-center gap-2.5 px-3 py-2.5 min-h-[40px] rounded-md text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]
                                  {{ request()->routeIs('pengguna.*') || request()->routeIs('admin.users.*')
                                      ? 'bg-white text-[#16324F] font-bold border-l-[3px] border-[#16324F] pl-[9px]'
                                      : 'text-[#3A404A] hover:bg-[#E7E3D9] hover:text-[#181A1F]' }}">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">manage_accounts</span>
                            <span>Pengguna</span>
                        </a>
                    @endif

                    <a href="{{ route('tentang') }}"
                       class="flex items-center gap-2.5 px-3 py-2.5 min-h-[40px] rounded-md text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]
                              {{ request()->routeIs('tentang')
                                  ? 'bg-white text-[#16324F] font-bold border-l-[3px] border-[#16324F] pl-[9px]'
                                  : 'text-[#3A404A] hover:bg-[#E7E3D9] hover:text-[#181A1F]' }}">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">info</span>
                        <span>Tentang Tim</span>
                    </a>
                </div>
            </div>
        </nav>

        {{-- Footer Sidebar: Identitas Pengguna --}}
        <div class="p-3 border-t border-[#DCD8CD] bg-[#E8E4DA]">
            @auth
                <div class="flex items-center gap-2.5 px-2 py-1.5">
                    <div class="w-8 h-8 rounded {{ $avatarBg }} flex items-center justify-center font-bold text-xs shrink-0">
                        {{ $initial }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-[#181A1F] truncate" title="{{ $headerUser?->name ?? 'Pengguna' }}">
                            {{ $headerUser?->name ?? 'Pengguna' }}
                        </p>
                        <p class="text-[11px] text-[#555C68] capitalize">{{ $demoRole }}</p>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                   class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white text-xs font-bold transition-colors">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">login</span>
                    <span>Masuk Portal</span>
                </a>
            @endauth
        </div>
    </aside>

    {{-- ============================================================
         KOLOM KANAN: TOP UTILITY BAR + KONTEN UTAMA
         ============================================================ --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Utility Bar --}}
        <header class="sticky top-0 z-40 w-full bg-white border-b border-[#E4E1D8]">
            <div class="px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 gap-3">

                    {{-- Kiri: Brand (Mobile) & Judul Halaman Aktif (Desktop) --}}
                    <div class="flex items-center gap-3 min-w-0">
                        <a href="{{ route('dashboard') }}" class="lg:hidden flex items-center gap-2 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] rounded">
                            <div class="w-8 h-8 rounded bg-[#16324F] text-white flex items-center justify-center font-editorial font-bold text-base">
                                E
                            </div>
                            <span class="font-editorial font-bold text-base text-[#181A1F]">EduKampus</span>
                        </a>

                        <div class="hidden lg:flex items-center gap-2 text-xs text-[#555C68] min-w-0">
                            <span class="font-semibold text-[#16324F]">EduKampus LMS</span>
                            <span aria-hidden="true">/</span>
                            <span class="truncate text-[#181A1F] font-medium">{{ $title ?? 'Portal Akademik' }}</span>
                        </div>
                    </div>

                    {{-- Kanan: Lonceng Notifikasi, Keluar & Toggle Mobile --}}
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">

                        @auth
                            {{-- Dropdown Lonceng Notifikasi --}}
                            <div class="relative shrink-0" id="notif-dropdown-wrapper">
                                <button
                                    type="button"
                                    id="notif-bell-button"
                                    class="relative flex items-center justify-center w-10 h-10 rounded-md bg-[#F7F6F2] hover:bg-[#EFECE4] text-[#181A1F] border border-[#E4E1D8] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]"
                                    title="Notifikasi"
                                    aria-label="Buka panel notifikasi"
                                    aria-haspopup="true"
                                    aria-controls="notif-dropdown-menu"
                                    aria-expanded="false"
                                >
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>

                                    <span
                                        id="navbar-notif-badge"
                                        class="{{ $unreadNotifCount > 0 ? '' : 'hidden' }} absolute -top-1.5 -right-1.5 flex h-4 min-w-4 items-center justify-center rounded bg-[#9A5B13] px-1 text-[10px] font-bold text-white tabular-nums"
                                    >
                                        {{ $unreadNotifCount > 99 ? '99+' : $unreadNotifCount }}
                                    </span>
                                </button>

                                {{-- Dropdown Preview Menu --}}
                                <div
                                    id="notif-dropdown-menu"
                                    class="hidden fixed left-4 right-4 top-[68px] sm:absolute sm:left-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-96 rounded-lg bg-white shadow-lg border border-[#DCD8CD] z-50 overflow-hidden divide-y divide-[#E4E1D8]"
                                >
                                    <div class="px-4 py-3 bg-[#F7F6F2] flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-xs text-[#181A1F]">Notifikasi</span>
                                            <span
                                                id="dropdown-unread-count"
                                                class="px-2 py-0.5 rounded text-[11px] font-bold bg-[#EFECE4] text-[#9A5B13] tabular-nums"
                                            >
                                                {{ $unreadNotifCount }} baru
                                            </span>
                                        </div>

                                        @if ($unreadNotifCount > 0)
                                            <form method="POST" action="{{ route('notifications.markAllAsRead') }}">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="text-[11px] font-bold text-[#16324F] hover:underline whitespace-nowrap cursor-pointer"
                                                >
                                                    Tandai semua dibaca
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    <div class="max-h-72 overflow-y-auto divide-y divide-[#EFECE4]">
                                        @forelse ($recentNotifications as $notif)
                                            @php
                                                $notifData = $notif->data ?? [];
                                                $notifType = $notifData['type'] ?? '';
                                                $isNew = is_null($notif->read_at);
                                                $notifIconBg = match ($notifType) {
                                                    'grade_submitted' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                                    'announcement_created' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                    default => 'bg-[#EFECE4] text-[#16324F] border-[#DCD8CD]',
                                                };
                                                $notifIconName = match ($notifType) {
                                                    'grade_submitted' => 'verified',
                                                    'announcement_created' => 'campaign',
                                                    default => 'assignment',
                                                };
                                            @endphp

                                            <div class="p-3.5 hover:bg-[#F7F6F2] transition-colors flex items-start gap-3 {{ $isNew ? 'bg-[#FAF8F2]' : '' }}">
                                                <div class="w-8 h-8 rounded border flex items-center justify-center shrink-0 {{ $notifIconBg }}">
                                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">
                                                        {{ $notifIconName }}
                                                    </span>
                                                </div>

                                                <div class="flex-1 min-w-0">
                                                    <p class="text-xs font-bold text-[#181A1F] truncate">
                                                        {{ $notifData['title'] ?? 'Pemberitahuan Baru' }}
                                                    </p>
                                                    <p class="text-[11px] text-[#555C68] line-clamp-1 mt-0.5">
                                                        {{ $notifData['message'] ?? 'Ada aktivitas terbaru di kelas Anda.' }}
                                                    </p>
                                                    <span class="text-[10px] text-[#7A818E] mt-1 block">
                                                        {{ $notif->created_at->diffForHumans() }}
                                                    </span>
                                                </div>

                                                @if ($isNew)
                                                    <form
                                                        method="POST"
                                                        action="{{ route('notifications.markAsRead', $notif->id) }}"
                                                        class="shrink-0"
                                                    >
                                                        @csrf
                                                        <button
                                                            type="submit"
                                                            class="p-1.5 rounded text-[#555C68] hover:text-[#16324F] hover:bg-[#EFECE4] cursor-pointer"
                                                            title="Tandai dibaca"
                                                            aria-label="Tandai notifikasi dibaca"
                                                        >
                                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">done</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        @empty
                                            <div class="p-6 text-center text-xs text-[#555C68]">
                                                Tidak ada notifikasi terbaru.
                                            </div>
                                        @endforelse
                                    </div>

                                    <div class="px-4 py-2.5 bg-[#F7F6F2] text-center">
                                        <a
                                            href="{{ route('notifications.index') }}"
                                            class="text-xs font-bold text-[#16324F] hover:underline inline-flex items-center justify-center gap-1"
                                        >
                                            <span>Lihat Seluruh Notifikasi</span>
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Nama Pengguna di Bar Atas (Tablet) --}}
                            <div class="hidden sm:flex lg:hidden items-center gap-2 pl-2 border-l border-[#E4E1D8]">
                                <div class="w-8 h-8 rounded {{ $avatarBg }} flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ $initial }}
                                </div>
                                <span class="text-xs font-bold text-[#181A1F] truncate max-w-[120px]">
                                    {{ $headerUser?->name ?? 'Pengguna' }}
                                </span>
                            </div>

                            {{-- Tombol Logout --}}
                            <form method="POST" action="{{ route('logout') }}" class="inline-flex shrink-0">
                                @csrf
                                <button
                                    type="submit"
                                    title="Keluar dari Akun"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[40px] rounded-md bg-white hover:bg-rose-50 text-[#991B1B] border border-[#E4E1D8] hover:border-rose-300 transition-colors text-xs font-bold whitespace-nowrap cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]"
                                >
                                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">logout</span>
                                    <span class="hidden sm:inline">Keluar</span>
                                </button>
                            </form>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white text-xs font-bold transition-colors whitespace-nowrap"
                            >
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">login</span>
                                <span>Masuk</span>
                            </a>
                        @endauth

                        {{-- Hamburger Mobile / Tablet (< lg) --}}
                        <button
                            type="button"
                            id="nav-toggle"
                            class="lg:hidden flex items-center justify-center min-w-[44px] min-h-[44px] rounded-md text-[#181A1F] hover:bg-[#EFECE4] border border-[#E4E1D8] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]"
                            aria-label="Toggle navigation"
                            aria-controls="mobile-nav"
                            aria-expanded="false"
                        >
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
                        </button>

                    </div>
                </div>

                {{-- Mobile Menu Drawer --}}
                <nav id="mobile-nav" class="hidden lg:hidden pb-4 border-t border-[#E4E1D8] pt-3 space-y-1" aria-label="Menu Mobile">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-md text-sm font-semibold transition-colors
                              {{ request()->routeIs('dashboard')
                                  ? 'bg-[#EFECE4] text-[#16324F] border-l-[3px] border-[#16324F]'
                                  : 'text-[#3A404A] hover:bg-[#F7F6F2]' }}">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('mata-kuliah.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-md text-sm font-semibold transition-colors
                              {{ request()->routeIs('mata-kuliah.*') || request()->routeIs('courses.*')
                                  ? 'bg-[#EFECE4] text-[#16324F] border-l-[3px] border-[#16324F]'
                                  : 'text-[#3A404A] hover:bg-[#F7F6F2]' }}">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">menu_book</span>
                        <span>Mata Kuliah</span>
                    </a>

                    @auth
                        <a href="{{ route('submissions.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-md text-sm font-semibold transition-colors
                                  {{ request()->routeIs('submissions.*') || request()->routeIs('pengumpulan.*')
                                      ? 'bg-[#EFECE4] text-[#16324F] border-l-[3px] border-[#16324F]'
                                      : 'text-[#3A404A] hover:bg-[#F7F6F2]' }}">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">assignment_turned_in</span>
                            <span>{{ $demoRole === 'mahasiswa' ? 'Tugas Saya' : 'Penilaian Pengumpulan' }}</span>
                        </a>

                        <a href="{{ route('grades.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-md text-sm font-semibold transition-colors
                                  {{ request()->routeIs('grades.*')
                                      ? 'bg-[#EFECE4] text-[#16324F] border-l-[3px] border-[#16324F]'
                                      : 'text-[#3A404A] hover:bg-[#F7F6F2]' }}">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">workspace_premium</span>
                            <span>Rekap Nilai</span>
                        </a>

                        <a href="{{ route('notifications.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-md text-sm font-semibold transition-colors
                                  {{ request()->routeIs('notifications.*')
                                      ? 'bg-[#EFECE4] text-[#16324F] border-l-[3px] border-[#16324F]'
                                      : 'text-[#3A404A] hover:bg-[#F7F6F2]' }}">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">notifications</span>
                            <span>Notifikasi</span>
                        </a>
                    @endauth

                    @if ($demoRole === 'admin')
                        <a href="{{ route('pengguna.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-md text-sm font-semibold transition-colors
                                  {{ request()->routeIs('pengguna.*') || request()->routeIs('admin.users.*')
                                      ? 'bg-[#EFECE4] text-[#16324F] border-l-[3px] border-[#16324F]'
                                      : 'text-[#3A404A] hover:bg-[#F7F6F2]' }}">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">manage_accounts</span>
                            <span>Pengguna</span>
                        </a>
                    @endif

                    <a href="{{ route('tentang') }}"
                       class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-md text-sm font-semibold transition-colors
                              {{ request()->routeIs('tentang')
                                  ? 'bg-[#EFECE4] text-[#16324F] border-l-[3px] border-[#16324F]'
                                  : 'text-[#3A404A] hover:bg-[#F7F6F2]' }}">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">info</span>
                        <span>Tentang</span>
                    </a>

                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-[#E4E1D8]">
                            @csrf
                            <button
                                type="submit"
                                class="w-full flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-md text-sm font-bold text-[#991B1B] hover:bg-rose-50 transition-colors cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                                <span>Keluar dari Akun</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-md text-sm font-bold text-[#16324F] hover:bg-[#EFECE4] transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                            <span>Masuk (Login)</span>
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        {{-- KONTEN UTAMA --}}
        <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

            {{-- Flash Messages --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     role="status"
                     class="mb-6 flex items-center justify-between px-4 py-3.5 rounded-lg bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-700 text-emerald-900">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-emerald-700 text-[20px]" aria-hidden="true">check_circle</span>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" type="button" aria-label="Tutup pemberitahuan" class="text-emerald-700 hover:text-emerald-900 p-1 rounded cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     role="alert"
                     class="mb-6 flex items-center justify-between px-4 py-3.5 rounded-lg bg-rose-50 border border-rose-200 border-l-4 border-l-rose-700 text-rose-900">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-rose-700 text-[20px]" aria-hidden="true">error</span>
                        <p class="text-sm font-medium">{{ session('error') }}</p>
                    </div>
                    <button @click="show = false" type="button" aria-label="Tutup peringatan" class="text-rose-700 hover:text-rose-900 p-1 rounded cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                    </button>
                </div>
            @endif

            @if (session('warning'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     role="status"
                     class="mb-6 flex items-center justify-between px-4 py-3.5 rounded-lg bg-amber-50 border border-amber-200 border-l-4 border-l-[#9A5B13] text-amber-900">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[#9A5B13] text-[20px]" aria-hidden="true">warning</span>
                        <p class="text-sm font-medium">{{ session('warning') }}</p>
                    </div>
                    <button @click="show = false" type="button" aria-label="Tutup peringatan" class="text-amber-800 hover:text-amber-950 p-1 rounded cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                    </button>
                </div>
            @endif

            {{ $slot }}
        </main>

    </div>

    {{-- Script Toggle Mobile, Dropdown Notifikasi & Realtime Auto-Polling --}}
    <script>
        const navToggle = document.getElementById('nav-toggle');
        const mobileNav = document.getElementById('mobile-nav');

        if (navToggle && mobileNav) {
            navToggle.addEventListener('click', function () {
                const isHidden = mobileNav.classList.toggle('hidden');
                navToggle.setAttribute('aria-expanded', String(!isHidden));
            });
        }

        // Toggle Dropdown Lonceng Notifikasi
        const bellBtn = document.getElementById('notif-bell-button');
        const notifMenu = document.getElementById('notif-dropdown-menu');

        if (bellBtn && notifMenu) {
            bellBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isHidden = notifMenu.classList.toggle('hidden');
                bellBtn.setAttribute('aria-expanded', String(!isHidden));
            });

            document.addEventListener('click', function (e) {
                if (!notifMenu.contains(e.target) && !bellBtn.contains(e.target)) {
                    notifMenu.classList.add('hidden');
                    bellBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // Dukungan Keyboard Escape untuk menutup panel aktif
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;

            if (notifMenu && !notifMenu.classList.contains('hidden')) {
                notifMenu.classList.add('hidden');
                bellBtn?.setAttribute('aria-expanded', 'false');
                bellBtn?.focus();
            }

            if (mobileNav && !mobileNav.classList.contains('hidden')) {
                mobileNav.classList.add('hidden');
                navToggle?.setAttribute('aria-expanded', 'false');
                navToggle?.focus();
            }
        });

        @auth
        // Realtime Auto-Polling Notifikasi setiap 30 detik
        setInterval(function () {
            fetch('{{ route('notifications.unreadCount') }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('navbar-notif-badge');

                    if (badge) {
                        if (data.unread_count > 0) {
                            badge.textContent = data.unread_count > 99
                                ? '99+'
                                : data.unread_count;
                            badge.classList.remove('hidden');
                        } else {
                            badge.classList.add('hidden');
                        }
                    }

                    const dropdownCount = document.getElementById('dropdown-unread-count');
                    if (dropdownCount) {
                        dropdownCount.textContent = data.unread_count + ' baru';
                    }
                })
                .catch(err => console.debug('Polling notifikasi error:', err));
        }, 30000);
        @endauth
    </script>

</body>
</html>
