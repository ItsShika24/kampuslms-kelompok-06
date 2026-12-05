<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Gangguan Server Internal | EduKampus</title>

    @if (file_exists(public_path('build/manifest.json')) || app()->environment('local'))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&family=Crimson+Pro:wght@600;700;800&display=swap" rel="stylesheet">
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    />
</head>
<body class="min-h-screen flex flex-col bg-[#F7F6F2] text-[#181A1F] antialiased overflow-x-clip">

    {{-- Header minimal tanpa query basis data agar tetap aman saat gangguan internal --}}
    <header class="sticky top-0 z-50 w-full bg-white border-b border-[#E4E1D8]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 py-1">
                    <div class="w-8 h-8 rounded bg-[#16324F] flex items-center justify-center text-white font-editorial font-bold text-lg">
                        E
                    </div>
                    <div class="leading-tight">
                        <span class="font-editorial text-[#181A1F] font-bold text-base block">EduKampus</span>
                        <span class="text-[11px] text-[#555C68] block">Portal Akademik</span>
                    </div>
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex items-center justify-center">
        <div class="max-w-lg w-full bg-white border border-[#E4E1D8] border-t-4 border-t-[#991B1B] rounded-lg p-8 text-center">

            <p class="font-editorial text-6xl font-bold text-[#181A1F] tabular-nums">500</p>

            <h1 class="mt-3 text-2xl font-bold text-[#181A1F]">
                Terjadi Gangguan Server
            </h1>

            <p class="mt-2.5 text-sm text-[#555C68] leading-relaxed">
                Maaf, sistem sedang mengalami kendala teknis internal saat memproses permintaan Anda. Silakan coba beberapa saat lagi atau kembali ke halaman utama.
            </p>

            <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
                <button
                    type="button"
                    onclick="window.location.reload()"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-md border border-[#DCD8CD] bg-[#F7F6F2] px-5 py-2.5 min-h-[44px] font-semibold text-[#181A1F] text-sm transition-colors hover:bg-[#EFECE4] cursor-pointer"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">refresh</span>
                    <span>Coba Lagi</span>
                </button>

                <a
                    href="{{ url('/dashboard') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-md bg-[#16324F] px-5 py-2.5 min-h-[44px] font-semibold text-white text-sm transition-colors hover:bg-[#0E2338]"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">home</span>
                    <span>Ke Halaman Utama</span>
                </a>
            </div>

        </div>
    </main>

</body>
</html>
