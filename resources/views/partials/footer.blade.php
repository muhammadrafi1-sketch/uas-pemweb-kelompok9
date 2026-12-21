<footer class="border-t border-line bg-surface">
    <div class="container-page py-14">
        <div class="grid gap-10 md:grid-cols-12">
            <div class="md:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-baseline gap-2">
                    <span class="font-display text-[34px] leading-none tracking-[-0.02em] text-ink">iSecond<span class="text-accent">.</span></span>
                    <span class="text-[9px] font-semibold uppercase tracking-[0.24em] text-ink-faint">Pre-owned</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-6 text-ink-soft">
                    Marketplace iPhone bekas dengan proses verifikasi pembayaran dan riwayat transaksi yang transparan.
                </p>
            </div>

            <div class="md:col-span-3 md:col-start-7">
                <h3 class="eyebrow-plain">Jelajahi</h3>
                <div class="mt-4 grid gap-2.5 text-sm text-ink-soft">
                    <a href="{{ route('home') }}" class="w-fit transition hover:text-ink">Beranda</a>
                    <a href="{{ route('products.index') }}" class="w-fit transition hover:text-ink">Katalog Produk</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="w-fit transition hover:text-ink">Riwayat Pesanan</a>
                    @else
                        <a href="{{ route('login') }}" class="w-fit transition hover:text-ink">Masuk</a>
                    @endauth
                </div>
            </div>

            <div class="md:col-span-3">
                <h3 class="eyebrow-plain">Transaksi Aman</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-ink-soft">
                    <li class="flex gap-2.5"><span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-accent"></span>Pembayaran diverifikasi admin.</li>
                    <li class="flex gap-2.5"><span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-accent"></span>Status pesanan dapat dilacak.</li>
                    <li class="flex gap-2.5"><span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-accent"></span>Ulasan hanya dari pembeli.</li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col justify-between gap-2 border-t border-line pt-6 text-xs text-ink-faint sm:flex-row">
            <p>&copy; {{ now()->year }} iSecond &middot; Proyek UAS Pemrograman Web Kelompok 9.</p>
            <p class="tracking-[0.02em]">Unit terkurasi, transaksi tercatat.</p>
        </div>
    </div>
</footer>
