<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduKampus — Portal Perkuliahan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400&family=Crimson+Pro:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>
<body class="min-h-screen bg-[#F7F6F2] text-[#181A1F] antialiased flex flex-col selection:bg-[#16324F] selection:text-white overflow-x-clip">

    {{-- Top Navigation --}}
    <header class="sticky top-0 z-50 bg-white border-b border-[#E4E1D8]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] rounded">
                <div class="w-9 h-9 rounded bg-[#16324F] text-white flex items-center justify-center font-editorial font-bold text-lg shrink-0">
                    E
                </div>
                <span class="font-editorial font-bold text-xl text-[#181A1F]">EduKampus</span>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3" aria-label="Navigasi Utama">
                <a href="{{ route('tentang') }}" class="px-3.5 py-2 min-h-[40px] inline-flex items-center rounded-md text-xs sm:text-sm font-medium text-[#3A404A] hover:text-[#181A1F] hover:bg-[#EFECE4] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                    Tentang
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs sm:text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-xs sm:text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                        <span>Masuk</span>
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 flex items-center py-16 sm:py-24">
        <section class="max-w-2xl space-y-6">
            <h1 class="font-editorial text-5xl sm:text-6xl font-bold text-[#181A1F] tracking-tight leading-[1.08]">
                EduKampus
            </h1>

            <p class="text-[#555C68] text-base sm:text-lg leading-relaxed">
                Portal pembelajaran daring untuk mengakses materi kuliah, mengumpulkan tugas, membaca pengumuman kelas, dan melihat rekap nilai semester.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 px-6 py-3 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] focus-visible:ring-offset-2">
                        <span>Buka Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 px-6 py-3 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] focus-visible:ring-offset-2">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                        <span>Masuk ke Portal</span>
                    </a>
                @endauth

                <span class="text-xs text-[#6B7280] font-medium px-2">
                    Semester Ganjil 2026/2027
                </span>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="mt-auto border-t border-[#DCD8CD] bg-white py-5 text-xs text-[#555C68]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p>&copy; {{ date('Y') }} EduKampus</p>
            <a href="{{ route('tentang') }}" class="text-[#16324F] font-semibold hover:underline">Tentang</a>
        </div>
    </footer>

</body>
</html>