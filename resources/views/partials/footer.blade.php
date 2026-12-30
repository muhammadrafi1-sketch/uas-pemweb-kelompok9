<footer class="mt-auto border-t border-line bg-paper">
    <div class="container-page py-12">
        <div class="grid gap-10 md:grid-cols-12">
            <div class="md:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5" aria-label="iCell - Beranda">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-ink text-paper shadow-card">
                        <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <rect x="7" y="2.75" width="10" height="18.5" rx="2.5" />
                            <path stroke-linecap="round" d="M10.5 5.5h3M11 18.25h2" />
                        </svg>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="text-[15px] font-semibold tracking-tight text-ink">iCell</span>
                        <span class="mt-1 text-[9.5px] font-medium uppercase tracking-[0.18em] text-ink-faint">iPhone Store</span>
                    </span>
                </a>
                <p class="mt-3 max-w-xs text-[13px] leading-6 text-ink-soft">
                    Penjualan iPhone bekas dengan kondisi yang diukur apa adanya, pembayaran diverifikasi admin, dan riwayat pesanan yang jelas.
                </p>
                <p class="mt-5 text-[12px] leading-5 text-ink-faint">
                    Setiap unit dicek fungsi dan baterainya sebelum dikirim.<br>
                    Ongkir tetap Rp 20.000 untuk semua pesanan.
                </p>
            </div>

            <div class="md:col-span-3">
                <h3 class="text-[12.5px] font-semibold text-ink">Belanja</h3>
                <div class="mt-3.5 grid gap-2.5 text-[13px] text-ink-soft">
                    <a href="{{ route('products.index') }}" class="w-fit transition-colors hover:text-ink">Semua iPhone</a>
                    <a href="{{ route('products.index', ['condition' => 'like_new']) }}" class="w-fit transition-colors hover:text-ink">Kondisi seperti baru</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="w-fit transition-colors hover:text-ink">Riwayat pesanan</a>
                        <a href="{{ route('profile.edit') }}" class="w-fit transition-colors hover:text-ink">Profil saya</a>
                    @else
                        <a href="{{ route('login') }}" class="w-fit transition-colors hover:text-ink">Masuk akun</a>
                        <a href="{{ route('register') }}" class="w-fit transition-colors hover:text-ink">Daftar pembeli</a>
                    @endauth
                </div>
            </div>

            <div class="md:col-span-4">
                <h3 class="text-[12.5px] font-semibold text-ink">Cara transaksi</h3>
                <ol class="mt-3.5 grid gap-2.5 text-[13px] text-ink-soft">
                    <li class="flex gap-2.5"><span class="text-ink-faint">01</span> Cek kondisi, baterai, dan warna unit.</li>
                    <li class="flex gap-2.5"><span class="text-ink-faint">02</span> Ajukan pesanan lewat akun pembeli.</li>
                    <li class="flex gap-2.5"><span class="text-ink-faint">03</span> Transfer, e-wallet, atau COD.</li>
                    <li class="flex gap-2.5"><span class="text-ink-faint">04</span> Pesanan diproses setelah pembayaran diverifikasi.</li>
                </ol>
            </div>
        </div>

        <div class="mt-10 flex flex-col justify-between gap-2 border-t border-line pt-6 text-[11.5px] text-ink-faint sm:flex-row">
            <p>&copy; {{ now()->year }} iCell. Semua hak dilindungi.</p>
            <p>Harga belum termasuk ongkos kirim.</p>
        </div>
    </div>
</footer>
