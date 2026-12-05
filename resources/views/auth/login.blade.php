<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Portal Akademik — EduKampus</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400&family=Crimson+Pro:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .login-input {
            padding-left: 2.75rem !important;
        }
    </style>
</head>
<body class="min-h-screen bg-[#F7F6F2] text-[#181A1F] antialiased flex flex-col justify-center items-center py-8 px-4 selection:bg-[#16324F] selection:text-white overflow-x-clip">

    <div class="w-full max-w-4xl mx-auto space-y-6" x-data="{
        showPassword: false,
        fillAccount(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
        }
    }">

        {{-- Framed Institutional Two-Column Sign-In Sheet --}}
        <div class="bg-white border border-[#DCD8CD] rounded-lg overflow-hidden grid grid-cols-1 md:grid-cols-12">

            {{-- Panel Kiri: Identitas Institusi & Konteks Portal --}}
            <div class="md:col-span-5 bg-[#16324F] text-white p-8 flex flex-col justify-between space-y-8">
                <div class="space-y-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-white hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded">
                        <span class="w-9 h-9 rounded bg-white text-[#16324F] flex items-center justify-center font-editorial font-bold text-lg">E</span>
                        <span class="font-editorial text-xl font-bold tracking-tight">EduKampus LMS</span>
                    </a>

                    <h1 class="font-editorial text-3xl font-bold leading-tight text-white pt-2">
                        Portal Pembelajaran &amp; Administrasi Kuliah
                    </h1>

                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                        Akses materi perkuliahan privat, pengumpulan tugas tervalidasi tenggat waktu, penilaian dosen, dan rekap nilai akademik.
                    </p>
                </div>

                <div class="border-t border-white/15 pt-5 text-xs text-slate-300 space-y-1.5">
                    <p class="font-bold text-white">SI2514024 Pemrograman Web</p>
                    <p>Semester Ganjil 2026/2027 &bull; Kelompok 06</p>
                </div>
            </div>

            {{-- Panel Kanan: Formulir Autentikasi --}}
            <div class="md:col-span-7 p-6 sm:p-9 flex flex-col justify-center">

                <div class="mb-6">
                    <h2 class="font-editorial text-2xl font-bold text-[#181A1F]">Masuk ke Akun Anda</h2>
                    <p class="text-xs text-[#555C68] mt-1">Gunakan kredensial resmi untuk mengakses sistem pembelajaran.</p>
                </div>

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="mb-5 p-3.5 rounded-md bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-700 text-emerald-900 text-xs flex items-center gap-2.5" role="status">
                        <span class="material-symbols-outlined text-emerald-700 text-[18px] shrink-0" aria-hidden="true">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 p-3.5 rounded-md bg-rose-50 border border-rose-200 border-l-4 border-l-rose-700 text-rose-900 text-xs flex items-center gap-2.5" role="alert">
                        <span class="material-symbols-outlined text-rose-700 text-[18px] shrink-0" aria-hidden="true">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{-- Form Login --}}
                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                    @csrf

                    {{-- Input Email --}}
                    <div>
                        <label for="email" class="block text-xs font-bold text-[#181A1F] mb-1.5">Alamat Email</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3.5 flex items-center pointer-events-none text-[#7A818E] z-10">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="nama@kampuslms.test"
                                class="login-input w-full pr-4 py-2.5 rounded-md bg-[#F7F6F2] focus:bg-white border text-sm text-[#181A1F] placeholder-[#7A818E] focus:outline-none focus:ring-2 transition-colors {{ $errors->any() ? 'border-rose-500 focus:ring-rose-500/20' : 'border-[#DCD8CD] focus:border-[#16324F] focus:ring-[#16324F]/20' }}"
                            />
                        </div>
                    </div>

                    {{-- Input Password --}}
                    <div>
                        <label for="password" class="block text-xs font-bold text-[#181A1F] mb-1.5">Kata Sandi</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3.5 flex items-center pointer-events-none text-[#7A818E] z-10">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">lock</span>
                            </span>
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="login-input w-full pr-12 py-2.5 rounded-md bg-[#F7F6F2] focus:bg-white border text-sm text-[#181A1F] placeholder-[#7A818E] focus:outline-none focus:ring-2 transition-colors {{ $errors->any() ? 'border-rose-500 focus:ring-rose-500/20' : 'border-[#DCD8CD] focus:border-[#16324F] focus:ring-[#16324F]/20' }}"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-pressed="showPassword.toString()"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute right-2 text-[#555C68] hover:text-[#181A1F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] p-2 rounded cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-[19px]" aria-hidden="true" x-text="showPassword ? 'visibility_off' : 'visibility'"></span>
                            </button>
                        </div>
                    </div>

                    {{-- Notifikasi Error --}}
                    @if ($errors->any())
                        <div class="p-3 rounded-md bg-rose-50 border border-rose-200 text-rose-900 text-xs flex items-center gap-2.5" role="alert">
                            <span class="material-symbols-outlined text-[18px] text-rose-700 shrink-0" aria-hidden="true">info</span>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    {{-- Ingat Saya --}}
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center gap-2 cursor-pointer text-[#555C68] hover:text-[#181A1F]">
                            <input
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded border-[#DCD8CD] text-[#16324F] focus:ring-[#16324F] cursor-pointer"
                            />
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    {{-- Tombol Submit --}}
                    <button
                        type="submit"
                        class="w-full py-3 px-4 min-h-[44px] rounded-md bg-[#16324F] hover:bg-[#0E2338] text-white font-bold text-sm transition-colors flex items-center justify-center gap-2 mt-4 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F] focus-visible:ring-offset-2"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                        <span>Masuk ke Akun</span>
                    </button>
                </form>

                {{-- Tombol Cepat Demo (Hanya tampil di lingkungan lokal/testing) --}}
                @if (app()->environment(['local', 'testing']))
                    <div class="mt-6 pt-5 border-t border-[#E4E1D8]">
                        <p class="text-[11px] font-bold text-[#555C68] mb-2.5">
                            Isi Cepat Akun Demo Lokal
                        </p>
                        <div class="grid grid-cols-3 gap-2">
                            <button
                                type="button"
                                @click="fillAccount('admin@kampuslms.test', 'password')"
                                class="px-2.5 py-2 min-h-[44px] rounded-md bg-[#F7F6F2] hover:bg-[#EFECE4] border border-[#DCD8CD] text-[#181A1F] text-xs transition-colors text-left cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]"
                            >
                                <span class="block font-bold">Admin</span>
                                <span class="text-[11px] text-[#555C68]">Sistem</span>
                            </button>
                            <button
                                type="button"
                                @click="fillAccount('dosen@kampuslms.test', 'password')"
                                class="px-2.5 py-2 min-h-[44px] rounded-md bg-[#F7F6F2] hover:bg-[#EFECE4] border border-[#DCD8CD] text-[#181A1F] text-xs transition-colors text-left cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]"
                            >
                                <span class="block font-bold">Dosen</span>
                                <span class="text-[11px] text-[#555C68]">Pengajar</span>
                            </button>
                            <button
                                type="button"
                                @click="fillAccount('mahasiswa@kampuslms.test', 'password')"
                                class="px-2.5 py-2 min-h-[44px] rounded-md bg-[#F7F6F2] hover:bg-[#EFECE4] border border-[#DCD8CD] text-[#181A1F] text-xs transition-colors text-left cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]"
                            >
                                <span class="block font-bold">Mahasiswa</span>
                                <span class="text-[11px] text-[#555C68]">Peserta</span>
                            </button>
                        </div>
                    </div>
                @endif

            </div>
        </div>

        {{-- Footer --}}
        <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-[#555C68] gap-2 px-1">
            <p>&copy; {{ date('Y') }} EduKampus LMS &bull; Kelompok 06</p>
            <a href="{{ route('home') }}" class="text-[#16324F] font-semibold hover:underline inline-flex items-center gap-1 py-1 rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16324F]">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

    </div>

</body>
</html>
