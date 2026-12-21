<x-app-layout title="Marketplace iPhone Bekas">
    <section class="relative overflow-hidden bg-gray-950 text-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(99,102,241,0.35),transparent_45%),radial-gradient(circle_at_bottom_left,rgba(14,165,233,0.25),transparent_40%)]"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-medium text-indigo-100">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Marketplace iPhone bekas terverifikasi
                    </span>
                    <h1 class="mt-5 text-4xl font-black leading-tight tracking-tight sm:text-5xl lg:text-6xl">
                        iPhone bekas berkualitas, transaksi lebih tenang.
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-7 text-gray-300">
                        Temukan unit dengan kondisi jelas, ajukan pesanan, unggah bukti pembayaran, dan pantau verifikasi admin dalam satu riwayat transaksi.
                    </p>

                    <form action="{{ route('products.index') }}" method="GET" class="mt-8 flex max-w-xl flex-col gap-3 sm:flex-row">
                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute left-4 top-3.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.15 6.15a7.5 7.5 0 0 0 10.5 10.5Z" />
                            </svg>
                            <input name="q" placeholder="Cari iPhone 13, 128GB, Midnight..." class="w-full rounded-xl border-white/10 bg-white/10 py-3 pl-12 pr-4 text-sm text-white placeholder:text-gray-400 focus:border-indigo-400 focus:ring-indigo-400">
                        </div>
                        <button type="submit" class="rounded-xl bg-indigo-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-400">Cari Produk</button>
                    </form>

                    <div class="mt-8 flex flex-wrap gap-6 text-sm">
                        <div>
                            <p class="text-2xl font-bold">{{ $stats['products'] }}</p>
                            <p class="text-gray-400">Unit tersedia</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold">{{ $stats['admins'] }}</p>
                            <p class="text-gray-400">Admin pengelola</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold">{{ $stats['reviews'] }}</p>
                            <p class="text-gray-400">Ulasan pembeli</p>
                        </div>
                    </div>
                </div>

                <div class="relative hidden lg:block">
                    <div class="absolute -right-8 -top-8 h-40 w-40 rounded-full bg-indigo-500/30 blur-3xl"></div>
                    <div class="relative mx-auto w-full max-w-md rotate-2 rounded-[2rem] border border-white/15 bg-white/10 p-4 shadow-2xl backdrop-blur">
                        <div class="rounded-[1.5rem] bg-gray-900 p-6">
                            <div class="mx-auto h-1.5 w-20 rounded-full bg-gray-700"></div>
                            <div class="mt-8 rounded-2xl bg-gradient-to-br from-indigo-500/30 to-sky-400/10 p-6 text-center">
                                <p class="text-3xl font-black tracking-tight">iPhone</p>
                                <p class="mt-1 text-sm text-indigo-200">Pre-owned, verified.</p>
                                <div class="mt-6 grid grid-cols-2 gap-3 text-left text-xs">
                                    <div class="rounded-xl bg-white/10 p-3">
                                        <p class="text-gray-400">Kondisi</p>
                                        <p class="mt-1 font-semibold">Like New</p>
                                    </div>
                                    <div class="rounded-xl bg-white/10 p-3">
                                        <p class="text-gray-400">Baterai</p>
                                        <p class="mt-1 font-semibold">95%</p>
                                    </div>
                                    <div class="rounded-xl bg-white/10 p-3">
                                        <p class="text-gray-400">Penyimpanan</p>
                                        <p class="mt-1 font-semibold">256GB</p>
                                    </div>
                                    <div class="rounded-xl bg-white/10 p-3">
                                        <p class="text-gray-400">Pembayaran</p>
                                        <p class="mt-1 font-semibold text-emerald-300">Terverifikasi</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 flex items-center justify-between rounded-xl border border-white/10 bg-white/5 p-3 text-xs">
                                <span class="text-gray-400">Pesanan #ORD-2026-0001</span>
                                <span class="rounded-full bg-emerald-500/20 px-2 py-1 font-medium text-emerald-300">Selesai</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Kategori</p>
                <h2 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">Pilih seri iPhone favoritmu</h2>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Lihat semua produk &rarr;</a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->id]) }}" class="rounded-2xl border border-gray-200 bg-white p-4 transition hover:border-indigo-300 hover:shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:hover:border-indigo-700">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $category->name }}</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $category->products_count }} unit tersedia</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="border-y border-gray-200 bg-white py-14 dark:border-gray-800 dark:bg-gray-900/50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Katalog</p>
                    <h2 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">Unit terbaru</h2>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Produk yang sedang tersedia untuk dipesan.</p>
                </div>
                <a href="{{ route('products.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Lihat katalog</a>
            </div>

            @if ($featuredProducts->isEmpty())
                <div class="mt-8 rounded-2xl border border-dashed border-gray-300 p-10 text-center text-sm text-gray-500 dark:border-gray-700">Belum ada produk tersedia.</div>
            @else
                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-lg font-bold text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300">1</span>
                <h3 class="mt-4 font-semibold text-gray-900 dark:text-white">Pilih unit</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Cek kondisi, baterai, penyimpanan, dan kelengkapan unit sebelum mengajukan pesanan.</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-lg font-bold text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300">2</span>
                <h3 class="mt-4 font-semibold text-gray-900 dark:text-white">Bayar & unggah bukti</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Pembayaran diverifikasi admin sebelum pesanan diproses.</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-lg font-bold text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300">3</span>
                <h3 class="mt-4 font-semibold text-gray-900 dark:text-white">Pantau pesanan</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Lihat riwayat status, QR transaksi, dan beri ulasan setelah selesai.</p>
            </div>
        </div>
    </section>

    @if ($reviews->isNotEmpty())
        <section class="border-t border-gray-200 bg-white py-14 dark:border-gray-800 dark:bg-gray-900/50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Kata pembeli</h2>
                <div class="mt-6 grid gap-5 md:grid-cols-3">
                    @foreach ($reviews as $review)
                        <figure class="rounded-2xl border border-gray-200 bg-gray-50 p-6 dark:border-gray-800 dark:bg-gray-900">
                            <div class="flex gap-0.5 text-amber-400">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                            <blockquote class="mt-4 text-sm leading-6 text-gray-700 dark:text-gray-300">"{{ $review->comment }}"</blockquote>
                            <figcaption class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                                {{ $review->reviewer->name }} &middot; {{ $review->product->name }}
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-indigo-600 px-6 py-10 text-center text-white sm:px-12">
            <h2 class="text-2xl font-bold sm:text-3xl">Siap menemukan iPhone bekasmu?</h2>
            <p class="mx-auto mt-3 max-w-2xl text-sm text-indigo-100">Daftar sebagai pembeli, ajukan pesanan, unggah bukti pembayaran, dan pantau verifikasi admin langsung dari dashboard.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('register') }}" class="rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">Daftar sebagai Pembeli</a>
                <a href="{{ route('products.index') }}" class="rounded-xl border border-white/30 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/10">Jelajahi Produk</a>
            </div>
        </div>
    </section>
</x-app-layout>
