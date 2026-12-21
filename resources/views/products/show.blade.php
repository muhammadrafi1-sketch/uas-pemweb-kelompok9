<x-app-layout :title="$product->name">
    <div class="container-page py-8 sm:py-10">
        <nav class="flex flex-wrap items-center gap-2 text-xs text-ink-faint" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition hover:text-ink">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('products.index') }}" class="transition hover:text-ink">Produk</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink-soft">{{ $product->name }}</span>
        </nav>

        <div class="mt-7 grid gap-10 lg:grid-cols-12 lg:gap-12">
            {{-- Visual --}}
            <div class="lg:col-span-7">
                <div class="lg:sticky lg:top-28">
                    <div class="overflow-hidden rounded-xl border border-line bg-surface p-2.5">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-lg">
                            <x-product-visual :product="$product" />

                            <span class="absolute left-4 top-4 badge {{ $product->isAvailable() ? 'badge-success' : 'badge-info' }} bg-paper/90 backdrop-blur-sm">
                                {{ $product->statusLabel() }}
                            </span>
                        </div>
                    </div>
                    <p class="mt-3 px-1 text-[11px] text-ink-faint">
                        {{ $product->image_path ? 'Foto unit aktual.' : 'Ilustrasi unit berdasarkan warna dan kapasitas.' }}
                    </p>
                </div>
            </div>

            {{-- Informasi & pembelian --}}
            <div class="lg:col-span-5">
                <p class="eyebrow-plain">{{ $product->category->name }} &middot; {{ $product->conditionLabel() }}</p>
                <h1 class="mt-4 font-display text-[40px] leading-[1.0] tracking-[-0.02em] text-ink sm:text-[48px]">
                    {{ $product->name }}
                </h1>

                <p class="mt-5 whitespace-pre-line text-[15px] leading-7 text-ink-soft">{{ $product->description }}</p>

                <dl class="mt-7 grid grid-cols-2 overflow-hidden rounded-lg border-l border-t border-line text-sm">
                    <div class="border-b border-r border-line p-4">
                        <dt class="text-[10.5px] font-medium uppercase tracking-[0.15em] text-ink-faint">Penyimpanan</dt>
                        <dd class="mt-1.5 font-medium text-ink">{{ $product->storage }}</dd>
                    </div>
                    <div class="border-b border-r border-line p-4">
                        <dt class="text-[10.5px] font-medium uppercase tracking-[0.15em] text-ink-faint">Warna</dt>
                        <dd class="mt-1.5 font-medium text-ink">{{ $product->color }}</dd>
                    </div>
                    <div class="border-b border-r border-line p-4">
                        <dt class="text-[10.5px] font-medium uppercase tracking-[0.15em] text-ink-faint">Baterai</dt>
                        <dd class="mt-1.5 font-medium text-ink">{{ $product->battery_health }}%</dd>
                    </div>
                    <div class="border-b border-r border-line p-4">
                        <dt class="text-[10.5px] font-medium uppercase tracking-[0.15em] text-ink-faint">Kondisi</dt>
                        <dd class="mt-1.5 font-medium text-ink">{{ $product->conditionLabel() }}</dd>
                    </div>
                </dl>

                <div class="mt-7 border-t border-line pt-6">
                    <div class="flex flex-wrap items-end justify-between gap-2">
                        <div>
                            <p class="text-[10.5px] font-medium uppercase tracking-[0.16em] text-ink-faint">Harga</p>
                            <p class="mt-1.5 font-display text-[38px] leading-none text-ink">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    <p class="mt-2.5 text-xs leading-5 text-ink-faint">
                        Belum termasuk ongkir Rp {{ number_format(\App\Http\Controllers\OrderController::SHIPPING_COST, 0, ',', '.') }}.
                    </p>

                    @auth
                        @if (auth()->user()->isBuyer())
                            @if ($product->isAvailable())
                                <a href="{{ route('orders.create', ['product' => $product->id]) }}" class="btn-primary mt-5 w-full">Ajukan Pesanan</a>
                            @else
                                <button disabled class="mt-5 flex w-full cursor-not-allowed items-center justify-center rounded-md bg-surface-alt px-5 py-2.5 text-[13.5px] font-semibold text-ink-faint">Produk tidak tersedia</button>
                            @endif
                        @else
                            <div class="mt-5 rounded-lg border border-gold/30 bg-gold/10 p-4 text-sm leading-6 text-gold">
                                Hanya akun pembeli yang dapat mengajukan pesanan.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-primary mt-5 w-full">Masuk untuk Memesan</a>
                    @endauth
                </div>

                <div class="mt-7 flex items-center gap-3 border-t border-line pt-5">
                    @if ($product->seller->photo_path)
                        <img src="{{ Storage::url($product->seller->photo_path) }}" alt="{{ $product->seller->name }}" class="h-10 w-10 rounded-full object-cover">
                    @else
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-line bg-accent-soft text-xs font-semibold text-accent">
                            {{ strtoupper(substr($product->seller->name, 0, 1)) }}
                        </span>
                    @endif
                    <div class="min-w-0">
                        <p class="text-[10.5px] font-medium uppercase tracking-[0.15em] text-ink-faint">Dikelola oleh</p>
                        <p class="mt-0.5 truncate text-sm font-semibold text-ink">{{ $product->seller->name }}</p>
                    </div>
                </div>

                <ul class="mt-6 space-y-2.5 border-t border-line pt-5 text-[13px] text-ink-soft">
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-1 h-3.5 w-3.5 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" /></svg>
                        Pembayaran diverifikasi admin.
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-1 h-3.5 w-3.5 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" /></svg>
                        Status pesanan dapat dipantau.
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-1 h-3.5 w-3.5 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" /></svg>
                        QR transaksi tersedia pada detail pesanan.
                    </li>
                </ul>
            </div>
        </div>

        {{-- Ulasan --}}
        <section class="mt-20 border-t border-line pt-12">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <p class="eyebrow">Ulasan</p>
                    <h2 class="section-title mt-4">Catatan pembeli.</h2>
                </div>
                <p class="text-sm text-ink-faint">{{ $product->reviews->count() }} ulasan untuk produk ini</p>
            </div>

            <div class="mt-9 grid gap-x-8 gap-y-8 md:grid-cols-2">
                @forelse ($product->reviews as $review)
                    <figure class="border-t border-line pt-5">
                        <div class="flex items-center justify-between gap-3">
                            <figcaption class="text-sm font-semibold text-ink">{{ $review->reviewer->name }}</figcaption>
                            <div class="text-[13px] tracking-[0.1em] text-gold" aria-label="Rating {{ $review->rating }} dari 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span aria-hidden="true">{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </div>
                        <blockquote class="mt-3 text-[15px] leading-7 text-ink-soft">{{ $review->comment }}</blockquote>
                        <p class="mt-3 text-xs text-ink-faint">{{ $review->created_at->format('d M Y') }}</p>
                    </figure>
                @empty
                    <div class="border-t border-line pt-5 text-sm text-ink-faint md:col-span-2">
                        Belum ada ulasan untuk produk ini.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Produk serupa --}}
        @if ($relatedProducts->isNotEmpty())
            <section class="mt-16 border-t border-line pt-12">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                    <div>
                        <p class="eyebrow">Lainnya</p>
                        <h2 class="section-title mt-4">Produk serupa.</h2>
                    </div>
                    <a href="{{ route('products.index', ['category' => $product->category_id]) }}" class="link-quiet w-fit text-sm">Lihat seri {{ $product->category->name }} &rarr;</a>
                </div>
                <div class="mt-9 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedProducts as $relatedProduct)
                        <x-product-card :product="$relatedProduct" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
