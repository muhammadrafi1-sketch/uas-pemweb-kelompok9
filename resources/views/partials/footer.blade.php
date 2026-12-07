<footer class="border-t border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-3 lg:px-8">
        <div>
            <div class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-sm font-bold text-white">iS</span>
                <span class="text-lg font-bold text-gray-900 dark:text-white">iSecond</span>
            </div>
            <p class="mt-3 max-w-sm text-sm text-gray-600 dark:text-gray-400">
                Marketplace iPhone bekas dengan proses verifikasi pembayaran dan riwayat transaksi yang transparan.
            </p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Navigasi</h3>
            <div class="mt-3 grid gap-2 text-sm text-gray-600 dark:text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Beranda</a>
                <a href="{{ route('products.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Katalog Produk</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Riwayat Pesanan</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Masuk</a>
                @endauth
            </div>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Transaksi Aman</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 dark:text-gray-400">
                <li>Pembayaran diverifikasi admin.</li>
                <li>Status pesanan dapat dilacak.</li>
                <li>Ulasan hanya dari pembeli.</li>
            </ul>
        </div>
    </div>

    <div class="border-t border-gray-200 py-4 text-center text-xs text-gray-500 dark:border-gray-800 dark:text-gray-500">
        &copy; {{ now()->year }} iSecond &middot; Proyek UAS Pemrograman Web Kelompok 9.
    </div>
</footer>
