<x-app-layout title="Marketplace iPhone Bekas">
    @php($heroProduct = $featuredProducts->first())

    {{-- Hero --}}
    <section class="border-b border-line">
        <div class="container-page">
            <div class="grid gap-14 py-14 sm:py-20 lg:grid-cols-12 lg:gap-10 lg:py-24">
                <div class="flex flex-col justify-center lg:col-span-7">
                    <p class="eyebrow">Marketplace iPhone bekas</p>

                    <h1 class="mt-6 font-display text-[52px] leading-[0.94] tracking-[-0.025em] text-ink sm:text-[72px] lg:text-[82px]">
                        iPhone bekas,<br>
                        <em class="italic text-accent">dipilih dengan teliti.</em>
                    </h1>

                    <p class="mt-7 max-w-lg text-[15.5px] leading-7 text-ink-soft">
                        Temukan unit dengan kondisi yang jelas, ajukan pesanan, unggah bukti pembayaran, lalu pantau verifikasi admin dalam satu riwayat transaksi.
                    </p>

                    <form action="{{ route('products.index') }}" method="GET" class="mt-9 flex max-w-xl items-center gap-3 border-b border-line-strong pb-2 transition focus-within:border-accent">
                        <svg class="h-5 w-5 shrink-0 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.15 6.15a7.5 7.5 0 0 0 10.5 10.5Z" />
                        </svg>
                        <label for="hero-search" class="sr-only">Cari iPhone</label>
                        <input id="hero-search" name="q" placeholder="Cari iPhone 13, 128GB, Midnight..." class="w-full border-0 bg-transparent px-0 py-2 text-[15px] text-ink placeholder:text-ink-faint focus:outline-none focus:ring-0">
                        <button type="submit" class="btn-primary shrink-0">Cari Produk</button>
                    </form>

                    <dl class="mt-12 grid max-w-lg grid-cols-3 gap-6 border-t border-line pt-6">
                        <div>
                            <dt class="text-[10.5px] font-medium uppercase tracking-[0.16em] text-ink-faint">Unit tersedia</dt>
                            <dd class="mt-2 font-display text-4xl leading-none text-ink">{{ $stats['products'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10.5px] font-medium uppercase tracking-[0.16em] text-ink-faint">Admin pengelola</dt>
                            <dd class="mt-2 font-display text-4xl leading-none text-ink">{{ $stats['admins'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10.5px] font-medium uppercase tracking-[0.16em] text-ink-faint">Ulasan pembeli</dt>
                            <dd class="mt-2 font-display text-4xl leading-none text-ink">{{ $stats['reviews'] }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-5 lg:flex lg:items-center">
                    <div class="relative mx-auto w-full max-w-[420px] lg:ml-auto">
                        <div class="absolute -left-4 top-5 hidden h-full w-full rounded-xl border border-line sm:block" aria-hidden="true"></div>

                        <div class="relative rounded-xl border border-line bg-surface p-3 shadow-card">
                            <div class="flex items-center justify-between px-1.5 pb-3 pt-1 text-[10px] font-medium uppercase tracking-[0.18em] text-ink-faint">
                                <span>Katalog pilihan</span>
                                <span>No. {{ str_pad((string) ($heroProduct?->id ?? 1), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>

                            @if ($heroProduct)
                                <a href="{{ route('products.show', $heroProduct) }}" class="group block">
                                    <div class="aspect-[4/3] overflow-hidden rounded-lg">
                                        <x-product-visual :product="$heroProduct" class="transition duration-500 group-hover:scale-[1.02]" />
                                    </div>
                                    <div class="flex items-end justify-between gap-4 px-1.5 pb-1.5 pt-4">
                                        <div class="min-w-0">
                                            <p class="text-[10.5px] font-medium uppercase tracking-[0.16em] text-ink-faint">
                                                {{ $heroProduct->category->name }} &middot; {{ $heroProduct->conditionLabel() }}
                                            </p>
                                            <h2 class="mt-1.5 font-display text-[27px] leading-none text-ink decoration-accent/40 underline-offset-[5px] group-hover:underline">
                                                {{ $heroProduct->name }}
                                            </h2>
                                        </div>
                                        <div class="shrink-0 text-right">
                                            <p class="text-[10px] font-medium uppercase tracking-[0.14em] text-ink-faint">Harga</p>
                                            <p class="mt-1 whitespace-nowrap text-[15px] font-semibold text-ink">
                                                Rp {{ number_format((float) $heroProduct->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            @else
                                <div class="flex aspect-[4/3] items-center justify-center rounded-lg border border-dashed border-line bg-surface-alt text-sm text-ink-faint">
                                    Katalog sedang disiapkan.
                                </div>
                            @endif
                        </div>

                        <div class="absolute -bottom-5 -left-3 hidden rotate-[-2deg] items-center gap-2 rounded-md border border-line bg-paper px-3.5 py-2 text-[11px] font-medium text-ink-soft shadow-card sm:flex">
                            <span class="h-1.5 w-1.5 rounded-full bg-accent"></span>
                            Pembayaran diverifikasi admin
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kategori --}}
    <section class="container-page py-16 sm:py-20">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Seri</p>
                <h2 class="section-title mt-4">Pilih berdasarkan seri.</h2>
            </div>
            <a href="{{ route('products.index') }}" class="link-quiet inline-flex w-fit items-center gap-1.5 text-sm">
                Lihat semua produk <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="mt-9 grid gap-x-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->id]) }}" class="group flex items-baseline justify-between gap-3 border-t border-line py-4 transition hover:border-ink">
                    <span class="text-[14.5px] font-medium text-ink transition group-hover:text-accent">{{ $category->name }}</span>
                    <span class="shrink-0 text-xs tabular-nums text-ink-faint">{{ $category->products_count }} unit</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Katalog pilihan --}}
    <section class="border-y border-line bg-surface/60">
        <div class="container-page py-16 sm:py-20">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <p class="eyebrow">Katalog</p>
                    <h2 class="section-title mt-4">Unit yang baru masuk.</h2>
                    <p class="mt-3 max-w-md text-[15px] leading-7 text-ink-soft">Produk yang sedang tersedia untuk dipesan.</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn-secondary btn-sm w-fit">Lihat katalog</a>
            </div>

            @if ($featuredProducts->isEmpty())
                <div class="empty-state mt-9">
                    <p class="font-display text-2xl text-ink">Belum ada produk tersedia.</p>
                    <p class="mt-2 text-sm text-ink-faint">Silakan kembali lagi nanti.</p>
                </div>
            @else
                <div class="mt-10 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Cara bertransaksi --}}
    <section class="bg-[#1D372D] text-[#F4EFE5]">
        <div class="container-page py-16 sm:py-20">
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-8">
                <div class="lg:col-span-4">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#D8B37A]">Cara bertransaksi</p>
                    <h2 class="mt-4 font-display text-4xl leading-[1.02] tracking-[-0.01em] sm:text-5xl">
                        Sederhana, dari <em class="italic text-[#E7D3AF]">pilih</em> sampai ulasan.
                    </h2>
                    <p class="mt-5 max-w-sm text-sm leading-6 text-white/60">
                        Tidak ada langkah berbelit. Setiap pembayaran dan perubahan status tercatat di halaman pesanan Anda.
                    </p>
                </div>

                <div class="grid gap-9 sm:grid-cols-3 lg:col-span-8 lg:gap-0">
                    <div class="border-t border-white/15 pt-6 sm:border-t-0 sm:pt-0 lg:border-l lg:border-t-0 lg:border-white/10 lg:px-7 lg:pt-0 first:lg:border-l-0 first:lg:pl-0">
                        <span class="font-display text-4xl leading-none text-[#D8B37A]">01</span>
                        <h3 class="mt-5 text-[15px] font-semibold text-white">Pilih unit</h3>
                        <p class="mt-2.5 text-sm leading-6 text-white/60">Cek kondisi, baterai, penyimpanan, dan kelengkapan unit sebelum mengajukan pesanan.</p>
                    </div>
                    <div class="border-t border-white/15 pt-6 sm:border-t-0 sm:pt-0 lg:border-l lg:border-t-0 lg:border-white/10 lg:px-7 first:lg:border-l-0 first:lg:pl-0">
                        <span class="font-display text-4xl leading-none text-[#D8B37A]">02</span>
                        <h3 class="mt-5 text-[15px] font-semibold text-white">Bayar &amp; unggah bukti</h3>
                        <p class="mt-2.5 text-sm leading-6 text-white/60">Pembayaran diverifikasi admin sebelum pesanan diproses dan dikirim.</p>
                    </div>
                    <div class="border-t border-white/15 pt-6 sm:border-t-0 sm:pt-0 lg:border-l lg:border-t-0 lg:border-white/10 lg:px-7 first:lg:border-l-0 first:lg:pl-0">
                        <span class="font-display text-4xl leading-none text-[#D8B37A]">03</span>
                        <h3 class="mt-5 text-[15px] font-semibold text-white">Pantau pesanan</h3>
                        <p class="mt-2.5 text-sm leading-6 text-white/60">Lihat riwayat status, QR transaksi, dan beri ulasan setelah unit diterima.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Ulasan --}}
    @if ($reviews->isNotEmpty())
        <section class="container-page py-16 sm:py-20">
            <div>
                <p class="eyebrow">Catatan pembeli</p>
                <h2 class="section-title mt-4">Apa kata mereka.</h2>
            </div>

            <div class="mt-9 grid gap-x-8 gap-y-9 md:grid-cols-3">
                @foreach ($reviews as $review)
                    <figure class="flex h-full flex-col border-t border-line pt-6">
                        <div class="flex gap-1 text-[13px] tracking-[0.12em] text-gold" aria-label="Rating {{ $review->rating }} dari 5">
                            @for ($i = 1; $i <= 5; $i++)
                                <span aria-hidden="true">{{ $i <= $review->rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                        <blockquote class="mt-5 font-display text-[23px] leading-[1.28] text-ink">
                            &ldquo;{{ $review->comment }}&rdquo;
                        </blockquote>
                        <figcaption class="mt-auto pt-6 text-xs text-ink-faint">
                            <span class="font-semibold text-ink-soft">{{ $review->reviewer->name }}</span>
                            &middot; {{ $review->product->name }}
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Ajakan --}}
    <section class="border-t border-line">
        <div class="container-page py-20 text-center sm:py-24">
            <p class="eyebrow-plain">Mulai sekarang</p>
            <h2 class="mx-auto mt-5 max-w-2xl font-display text-4xl leading-[1.04] tracking-[-0.01em] text-ink sm:text-5xl">
                Unit berikutnya mungkin sudah menunggu di katalog.
            </h2>
            <p class="mx-auto mt-5 max-w-xl text-[15px] leading-7 text-ink-soft">
                Buat akun pembeli untuk mengajukan pesanan, atau lihat dulu unit yang sedang tersedia.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">Buka Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary">Daftar sebagai Pembeli</a>
                @endauth
                <a href="{{ route('products.index') }}" class="btn-secondary">Jelajahi Produk</a>
            </div>
        </div>
    </section>
</x-app-layout>
