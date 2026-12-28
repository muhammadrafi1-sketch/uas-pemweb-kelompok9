<x-app-layout :title="$product->name">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Beranda</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Produk</a>
            <span>/</span>
            <span class="truncate text-gray-700 dark:text-gray-300">{{ $product->name }}</span>
        </nav>

        <div class="mt-6 grid gap-8 lg:grid-cols-5">
            <div class="lg:col-span-3">
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                    <div class="relative aspect-[4/3] bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900">
                        @if ($product->image_path)
                            <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full flex-col items-center justify-center">
                                <p class="text-6xl font-black tracking-tight text-gray-400 dark:text-gray-600">iPhone</p>
                                <p class="mt-2 text-sm font-medium uppercase tracking-[0.3em] text-gray-400 dark:text-gray-500">{{ $product->storage }}</p>
                            </div>
                        @endif

                        <span class="absolute left-4 top-4 rounded-full px-3 py-1.5 text-xs font-semibold {{ $product->isAvailable() ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/70 dark:text-emerald-300' : 'bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                            {{ $product->statusLabel() }}
                        </span>
                    </div>
                </div>

                <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $product->name }}</h1>
                    <div class="mt-2 flex flex-wrap items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                        <span>{{ $product->category->name }}</span>
                        <span>&middot;</span>
                        <span>{{ $product->conditionLabel() }}</span>
                        <span>&middot;</span>
                        <span>Baterai {{ $product->battery_health }}%</span>
                    </div>

                    <p class="mt-5 whitespace-pre-line text-sm leading-7 text-gray-700 dark:text-gray-300">{{ $product->description }}</p>

                    <dl class="mt-6 grid grid-cols-2 gap-4 rounded-xl bg-gray-50 p-4 text-sm dark:bg-gray-800/60 sm:grid-cols-4">
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Penyimpanan</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white">{{ $product->storage }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Warna</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white">{{ $product->color }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Baterai</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white">{{ $product->battery_health }}%</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Kondisi</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white">{{ $product->conditionLabel() }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="sticky top-24 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Harga</p>
                    <p class="mt-1 text-3xl font-black text-gray-900 dark:text-white">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Belum termasuk ongkir Rp {{ number_format(\App\Http\Controllers\OrderController::SHIPPING_COST, 0, ',', '.') }}.</p>

                    @auth
                        @if (auth()->user()->isBuyer())
                            @if ($product->isAvailable())
                                <a href="{{ route('orders.create', ['product' => $product->id]) }}" class="mt-5 flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Ajukan Pesanan</a>
                            @else
                                <button disabled class="mt-5 w-full cursor-not-allowed rounded-xl bg-gray-200 px-4 py-3 text-sm font-semibold text-gray-500 dark:bg-gray-800 dark:text-gray-400">Produk tidak tersedia</button>
                            @endif
                        @else
                            <div class="mt-5 rounded-xl bg-amber-50 p-4 text-sm text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">
                                Hanya akun pembeli yang dapat mengajukan pesanan.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="mt-5 flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Masuk untuk Memesan</a>
                    @endauth

                    <div class="mt-6 border-t border-gray-200 pt-5 dark:border-gray-800">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Penjual</p>
                        <div class="mt-3 flex items-center gap-3">
                            @if ($product->seller->photo_path)
                                <img src="{{ Storage::url($product->seller->photo_path) }}" alt="{{ $product->seller->name }}" class="h-10 w-10 rounded-full object-cover">
                            @else
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700 dark:bg-indigo-900/60 dark:text-indigo-300">{{ strtoupper(substr($product->seller->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $product->seller->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Penjual terverifikasi</p>
                            </div>
                        </div>
                    </div>

                    <ul class="mt-6 space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <li>Pembayaran diverifikasi admin.</li>
                        <li>Status pesanan dapat dipantau.</li>
                        <li>QR transaksi tersedia pada detail pesanan.</li>
                    </ul>
                </div>
            </div>
        </div>

        <section class="mt-10">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Ulasan pembeli</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $product->reviews->count() }} ulasan untuk produk ini.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 md:grid-cols-2">
                @forelse ($product->reviews as $review)
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $review->reviewer->name }}</p>
                            <div class="text-amber-400">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </div>
                        <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">{{ $review->comment }}</p>
                        <p class="mt-3 text-xs text-gray-400">{{ $review->created_at->format('d M Y') }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-gray-300 p-6 text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400 md:col-span-2">Belum ada ulasan untuk produk ini.</div>
                @endforelse
            </div>
        </section>

        @if ($relatedProducts->isNotEmpty())
            <section class="mt-10">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Produk serupa</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedProducts as $relatedProduct)
                        <x-product-card :product="$relatedProduct" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
