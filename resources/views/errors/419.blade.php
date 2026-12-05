<x-layout title="419 - Halaman Kedaluwarsa">

    <div class="min-h-[65vh] flex items-center justify-center px-4">
        <div class="max-w-lg w-full bg-white border border-[#E4E1D8] border-t-4 border-t-[#9A5B13] rounded-lg p-8 text-center">

            <p class="font-editorial text-6xl font-bold text-[#181A1F] tabular-nums">419</p>

            <h1 class="mt-3 text-2xl font-bold text-[#181A1F]">
                Sesi Halaman Kedaluwarsa
            </h1>

            <p class="mt-2.5 text-sm text-[#555C68] leading-relaxed">
                Maaf, sesi atau token keamanan halaman Anda telah kedaluwarsa karena terlalu lama tidak aktif. Silakan muat ulang halaman atau kembali ke portal untuk melanjutkan.
            </p>

            <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
                <button
                    type="button"
                    onclick="window.location.reload()"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-md border border-[#DCD8CD] bg-[#F7F6F2] px-5 py-2.5 min-h-[44px] font-semibold text-[#181A1F] text-sm transition-colors hover:bg-[#EFECE4] cursor-pointer"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">refresh</span>
                    <span>Muat Ulang Halaman</span>
                </button>

                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-md bg-[#16324F] px-5 py-2.5 min-h-[44px] font-semibold text-white text-sm transition-colors hover:bg-[#0E2338]"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                        <span>Ke Dashboard</span>
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-md bg-[#16324F] px-5 py-2.5 min-h-[44px] font-semibold text-white text-sm transition-colors hover:bg-[#0E2338]"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                        <span>Kembali ke Login</span>
                    </a>
                @endauth
            </div>

        </div>
    </div>

</x-layout>
