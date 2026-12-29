<x-app-layout :title="$product->name">
    <div class="container-page py-6 sm:py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-[11.5px] text-ink-faint" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition-colors hover:text-ink">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('products.index') }}" class="transition-colors hover:text-ink">Katalog</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink-soft">{{ $product->name }}</span>
        </nav>

        <div class="mt-6 grid gap-8 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-7">
                <div class="lg:sticky lg:top-24">
                    <div class="relative overflow-hidden tile-image">
                        <div class="aspect-square w-full p-8 sm:p-12">
                            <x-product-visual :product="$product" />
                        </div>

                        <span class="absolute left-4 top-4 rounded-md bg-black/5 px-2 py-1 text-[11px] font-medium text-ink-soft">
                            {{ $product->conditionLabel() }}
                        </span>

                        @unless ($product->isAvailable())
                            <span class="absolute right-4 top-4 rounded-md bg-black/75 px-2 py-1 text-[11px] font-medium text-white">
                                {{ $product->statusLabel() }}
                            </span>
                        @endunless
                    </div>

                    <p class="mt-2.5 text-[11.5px] text-ink-faint">
                        {{ $product->image_path ? 'Foto referensi unit, kondisi aktual sesuai deskripsi.' : 'Ilustrasi unit berdasarkan warna dan kapasitas.' }}
                    </p>
                </div>
            </div>

            <div class="lg:col-span-5">
                <p class="text-[11.5px] font-medium uppercase tracking-[0.16em] text-ink-faint">{{ $product->category->name }}</p>

                <h1 class="mt-2 text-[27px] font-semibold leading-tight tracking-tightest text-ink sm:text-[32px]">{{ $product->name }}</h1>

                <p class="mt-3 text-[13.5px] leading-7 text-ink-soft">{{ $product->description }}</p>

                <div class="mt-6 border-t border-line">
                    <div class="spec-row">
                        <dt class="spec-key">Harga</dt>
                        <dd class="spec-value text-[19px] tracking-tight">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</dd>
                    </div>
                    <div class="spec-row">
                        <dt class="spec-key">Penyimpanan</dt>
                        <dd class="spec-value">{{ $product->storage }}</dd>
                    </div>
                    <div class="spec-row">
                        <dt class="spec-key">Warna</dt>
                        <dd class="spec-value">{{ $product->color }}</dd>
                    </div>
                    <div class="spec-row">
                        <dt class="spec-key">Kesehatan baterai</dt>
                        <dd class="spec-value">{{ $product->battery_health }}%</dd>
                    </div>
                    <div class="spec-row">
                        <dt class="spec-key">Kondisi</dt>
                        <dd class="spec-value">{{ $product->conditionLabel() }}</dd>
                    </div>
                    <div class="spec-row">
                        <dt class="spec-key">Status</dt>
                        <dd class="spec-value">{{ $product->statusLabel() }}</dd>
                    </div>
                </div>

                <p class="mt-4 text-[11.5px] leading-5 text-ink-faint">
                    Harga belum termasuk ongkos kirim Rp {{ number_format(\App\Http\Controllers\OrderController::SHIPPING_COST, 0, ',', '.') }}.
                </p>

                @auth
                    @if (auth()->user()->isBuyer())
                        @if ($product->isAvailable())
                            <a href="{{ route('orders.create', ['product' => $product->id]) }}" class="btn-primary mt-5 w-full">Ajukan pesanan</a>
                        @else
                            <button disabled class="btn-secondary mt-5 w-full cursor-not-allowed opacity-60">Unit tidak tersedia</button>
                        @endif
                    @else
                        <div class="mt-5 rounded-lg border border-gold/25 bg-gold/10 px-4 py-3 text-[12.5px] leading-6 text-gold">
                            Hanya akun pembeli yang dapat mengajukan pesanan.
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-primary mt-5 w-full">Masuk untuk memesan</a>
                @endauth

                <div class="mt-5 flex items-center gap-3 border-t border-line pt-5">
                    @if ($product->seller->photo_path)
                        <img src="{{ Storage::url($product->seller->photo_path) }}" alt="{{ $product->seller->name }}" class="h-9 w-9 rounded-full object-cover">
                    @else
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-line bg-surface-alt text-[11px] font-semibold text-ink-soft">
                            {{ strtoupper(substr($product->seller->name, 0, 1)) }}
                        </span>
                    @endif
                    <div class="min-w-0">
                        <p class="text-[11px] text-ink-faint">Dikelola oleh</p>
                        <p class="truncate text-[13px] font-medium text-ink">{{ $product->seller->name }}</p>
                    </div>
                </div>

                <ul class="mt-5 space-y-2 text-[12.5px] leading-6 text-ink-soft">
                    @foreach (['Pembayaran diverifikasi admin sebelum unit dikirim.', 'Status pesanan dapat dipantau dari dashboard.', 'QR transaksi tersedia pada detail pesanan.'] as $note)
                        <li class="flex items-start gap-2">
                            <svg class="mt-1 h-3.5 w-3.5 shrink-0 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" /></svg>
                            {{ $note }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <section class="mt-14 border-t border-line pt-8">
            <div class="flex flex-col justify-between gap-1.5 sm:flex-row sm:items-end">
                <h2 class="section-title">Ulasan pembeli</h2>
                <p class="text-[12.5px] text-ink-faint">{{ $product->reviews->count() }} ulasan untuk unit ini</p>
            </div>

            <div class="mt-6 grid gap-x-8 gap-y-6 md:grid-cols-2">
                @forelse ($product->reviews as $review)
                    <figure class="border-t border-line pt-4">
                        <div class="flex items-center justify-between gap-3">
                            <figcaption class="text-[13px] font-medium text-ink">{{ $review->reviewer->name }}</figcaption>
                            <div class="flex items-center gap-0.5 text-[11.5px] text-ink" aria-label="Rating {{ $review->rating }} dari 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span aria-hidden="true" class="{{ $i <= $review->rating ? '' : 'text-line-strong' }}">&#9733;</span>
                                @endfor
                            </div>
                        </div>
                        <blockquote class="mt-2.5 text-[13.5px] leading-7 text-ink-soft">{{ $review->comment }}</blockquote>
                        <p class="mt-2.5 text-[11.5px] text-ink-faint">{{ $review->created_at->format('d M Y') }}</p>
                    </figure>
                @empty
                    <p class="border-t border-line pt-4 text-[13px] text-ink-faint md:col-span-2">Belum ada ulasan untuk unit ini.</p>
                @endforelse
            </div>
        </section>

        @if ($relatedProducts->isNotEmpty())
            <section class="mt-14 border-t border-line pt-8">
                <div class="flex items-end justify-between gap-4">
                    <h2 class="section-title">Unit lain dari seri ini</h2>
                    <a href="{{ route('products.index', ['category' => $product->category_id]) }}" class="link-quiet shrink-0">Lihat semua &rarr;</a>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 sm:gap-x-5 lg:grid-cols-4">
                    @foreach ($relatedProducts as $relatedProduct)
                        <x-product-card :product="$relatedProduct" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
