<x-app-layout title="iPhone Bekas Berkualitas">
    @php($heroProduct = $featuredProducts->first())

    <section class="border-b border-line">
        <div class="container-page">
            <div class="grid items-center gap-10 py-10 lg:grid-cols-12 lg:gap-14 lg:py-16">
                <div class="lg:col-span-6">
                    <p class="text-[11.5px] font-medium uppercase tracking-[0.16em] text-ink-faint">
                        Toko iPhone bekas
                    </p>

                    <h1 class="mt-4 text-[34px] font-semibold leading-[1.1] tracking-tightest text-ink sm:text-[44px]">
                        iPhone bekas siap pakai, kondisi apa adanya.
                    </h1>

                    <p class="mt-4 max-w-md text-[14.5px] leading-7 text-ink-soft">
                        Setiap unit dicek fungsi dan baterainya sebelum dijual. Pilih model yang cocok, ajukan pesanan, lalu pantau verifikasi pembayaran sampai unit diterima.
                    </p>

                    <form action="{{ route('products.index') }}" method="GET" class="mt-7 flex max-w-md items-center gap-1.5 rounded-full border border-line-strong bg-surface p-1.5">
                        <label for="hero-search" class="sr-only">Cari iPhone</label>
                        <svg class="ml-2.5 h-4 w-4 shrink-0 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.15 6.15a7.5 7.5 0 0 0 10.5 10.5Z" />
                        </svg>
                        <input id="hero-search" name="q" placeholder="Cari iPhone 13, 128GB, Midnight" class="w-full min-w-0 border-0 bg-transparent px-1 py-1.5 text-[13.5px] text-ink placeholder:text-ink-faint focus:outline-none focus:ring-0">
                        <button type="submit" class="btn-primary shrink-0 rounded-full px-5">Cari</button>
                    </form>

                    <dl class="mt-9 flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-line pt-6">
                        <div>
                            <dd class="text-[19px] font-semibold tracking-tight text-ink">{{ $stats['products'] }}</dd>
                            <dt class="mt-0.5 text-[11.5px] text-ink-faint">Unit tersedia</dt>
                        </div>
                        <div class="h-8 w-px bg-line" aria-hidden="true"></div>
                        <div>
                            <dd class="text-[19px] font-semibold tracking-tight text-ink">{{ $categories->count() }}</dd>
                            <dt class="mt-0.5 text-[11.5px] text-ink-faint">Seri iPhone</dt>
                        </div>
                        <div class="h-8 w-px bg-line" aria-hidden="true"></div>
                        <div>
                            <dd class="text-[19px] font-semibold tracking-tight text-ink">{{ $stats['reviews'] }}</dd>
                            <dt class="mt-0.5 text-[11.5px] text-ink-faint">Ulasan pembeli</dt>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-6">
                    @if ($heroProduct)
                        <div class="overflow-hidden rounded-2xl border border-line tile-image">
                            <div class="aspect-[4/3] w-full p-7 sm:p-10">
                                <x-product-visual :product="$heroProduct" />
                            </div>

                            <div class="flex items-center justify-between gap-4 border-t border-line bg-surface px-5 py-4">
                                <div class="min-w-0">
                                    <p class="truncate text-[13.5px] font-medium text-ink">{{ $heroProduct->name }}</p>
                                    <p class="mt-0.5 truncate text-[11.5px] text-ink-faint">
                                        {{ $heroProduct->color }} &middot; Baterai {{ $heroProduct->battery_health }}% &middot; {{ $heroProduct->conditionLabel() }}
                                    </p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="text-[15px] font-semibold tracking-tight text-ink">Rp {{ number_format((float) $heroProduct->price, 0, ',', '.') }}</p>
                                    <a href="{{ route('products.show', $heroProduct) }}" class="mt-0.5 inline-block text-[11.5px] font-medium text-accent hover:underline">Lihat unit</a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex aspect-[4/3] items-center justify-center rounded-2xl border border-dashed border-line-strong bg-surface-alt text-[13px] text-ink-faint">
                            Katalog sedang disiapkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="container-page py-10 sm:py-14">
        <div class="flex items-end justify-between gap-4">
            <h2 class="section-title">Pilih seri iPhone</h2>
            <a href="{{ route('products.index') }}" class="link-quiet shrink-0">Semua unit &rarr;</a>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->id]) }}" class="group flex items-baseline justify-between gap-3 rounded-lg border border-line px-4 py-3 transition-colors hover:border-ink/20 hover:bg-surface-alt">
                    <span class="text-[13.5px] font-medium text-ink">{{ $category->name }}</span>
                    <span class="shrink-0 text-[11.5px] text-ink-faint">{{ $category->products_count > 0 ? $category->products_count.' unit' : 'Habis' }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="border-y border-line bg-surface-alt/60 py-10 sm:py-14">
        <div class="container-page">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="section-title">Unit terbaru</h2>
                    <p class="mt-1.5 text-[13px] text-ink-soft">Stok paling baru yang bisa dipesan hari ini.</p>
                </div>
                <a href="{{ route('products.index') }}" class="link-quiet shrink-0">Lihat katalog &rarr;</a>
            </div>

            @if ($featuredProducts->isEmpty())
                <div class="empty-state mt-7">
                    <p class="text-[15px] font-medium text-ink">Belum ada unit tersedia.</p>
                    <p class="mt-1.5 text-[13px] text-ink-faint">Silakan cek kembali beberapa saat lagi.</p>
                </div>
            @else
                <div class="mt-7 grid grid-cols-2 gap-x-4 gap-y-8 sm:gap-x-5 lg:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="container-page py-10 sm:py-14">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4 lg:gap-0">
            <div class="lg:border-r lg:border-line lg:pr-6">
                <h3 class="text-[13.5px] font-semibold text-ink">Kondisi terukur</h3>
                <p class="mt-2 text-[12.5px] leading-6 text-ink-soft">Grade unit dan kesehatan baterai dicantumkan di setiap produk.</p>
            </div>
            <div class="lg:border-r lg:border-line lg:px-6">
                <h3 class="text-[13.5px] font-semibold text-ink">Fungsi dicek</h3>
                <p class="mt-2 text-[12.5px] leading-6 text-ink-soft">Kamera, speaker, tombol, dan sinyal diperiksa sebelum dikirim.</p>
            </div>
            <div class="lg:border-r lg:border-line lg:px-6">
                <h3 class="text-[13.5px] font-semibold text-ink">Bayar aman</h3>
                <p class="mt-2 text-[12.5px] leading-6 text-ink-soft">Transfer bank, e-wallet, atau COD. Pembayaran diverifikasi admin.</p>
            </div>
            <div class="lg:pl-6">
                <h3 class="text-[13.5px] font-semibold text-ink">Pesanan terlacak</h3>
                <p class="mt-2 text-[12.5px] leading-6 text-ink-soft">Setiap perubahan status tercatat pada riwayat pesanan.</p>
            </div>
        </div>
    </section>

    @if ($reviews->isNotEmpty())
        <section class="border-y border-line bg-surface-alt/60 py-10 sm:py-14">
            <div class="container-page">
                <div class="flex items-end justify-between gap-4">
                    <h2 class="section-title">Ulasan pembeli</h2>
                    <p class="text-[12.5px] text-ink-faint">{{ $stats['reviews'] }} ulasan dari transaksi selesai</p>
                </div>

                <div class="mt-7 grid gap-x-8 gap-y-8 md:grid-cols-3">
                    @foreach ($reviews as $review)
                        <figure class="border-t border-line-strong pt-4">
                            <div class="flex items-center gap-1 text-[12px] text-ink" aria-label="Rating {{ $review->rating }} dari 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span aria-hidden="true" class="{{ $i <= $review->rating ? '' : 'text-line-strong' }}">&#9733;</span>
                                @endfor
                            </div>
                            <blockquote class="mt-3 text-[13.5px] leading-7 text-ink-soft">
                                &ldquo;{{ $review->comment }}&rdquo;
                            </blockquote>
                            <figcaption class="mt-4 text-[12px] text-ink-faint">
                                <span class="font-medium text-ink">{{ $review->reviewer->name }}</span>
                                &middot; {{ $review->product->name }}
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="container-page py-10 sm:py-14">
        <div class="rounded-2xl bg-ink px-6 py-10 text-paper sm:px-10 sm:py-12">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-xl">
                    <h2 class="text-[24px] font-semibold leading-tight tracking-tight text-paper sm:text-[28px]">
                        Belum yakin pilih model yang mana?
                    </h2>
                    <p class="mt-2.5 text-[13.5px] leading-6 text-paper/70">
                        Bandingkan seluruh unit yang tersedia, lengkap dengan kapasitas, warna, dan kondisi baterainya.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    <a href="{{ route('products.index') }}" class="btn bg-paper text-ink hover:bg-paper/90">Lihat semua unit</a>
                    @guest
                        <a href="{{ route('register') }}" class="btn border border-paper/25 text-paper hover:bg-paper/10">Daftar pembeli</a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
