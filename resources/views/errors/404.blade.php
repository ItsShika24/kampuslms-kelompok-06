<x-layout title="404 - Halaman Tidak Ditemukan">

    <div class="min-h-[65vh] flex items-center justify-center px-4">
        <div class="max-w-lg w-full bg-white border border-[#E4E1D8] border-t-4 border-t-[#16324F] rounded-lg p-8 text-center">

            <p class="font-editorial text-6xl font-bold text-[#16324F] tabular-nums">404</p>

            <h1 class="mt-3 text-2xl font-bold text-[#181A1F]">
                Halaman Tidak Ditemukan
            </h1>

            <p class="mt-2.5 text-sm text-[#555C68] leading-relaxed">
                Maaf, tautan atau halaman yang Anda tuju tidak ditemukan atau telah dipindahkan.
            </p>

            <div class="mt-7">
                <a
                    href="{{ route('dashboard') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-[#16324F] px-6 py-2.5 min-h-[44px] font-semibold text-white text-sm transition-colors hover:bg-[#0E2338]"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>

        </div>
    </div>

</x-layout>
