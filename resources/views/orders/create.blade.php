<x-app-layout title="Ajukan Pesanan">
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Checkout</p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">Ajukan pesanan</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Periksa detail produk dan lengkapi alamat pengiriman.</p>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-5">
            <section class="lg:col-span-3">
                <form method="POST" action="{{ route('orders.store') }}" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div>
                        <x-input-label for="shipping_address" value="Alamat pengiriman" />
                        <textarea id="shipping_address" name="shipping_address" rows="4" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                        <x-input-error :messages="$errors->get('shipping_address')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="notes" value="Catatan untuk penjual (opsional)" />
                        <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" placeholder="Contoh: mohon packing bubble wrap tambahan.">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                    </div>

                    <div class="mt-6 rounded-xl bg-amber-50 p-4 text-sm text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">
                        Pesanan akan berstatus <strong>Menunggu Pembayaran</strong>. Setelah pesanan dibuat, unggah bukti pembayaran pada halaman detail pesanan.
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Buat Pesanan</button>
                        <a href="{{ route('products.show', $product) }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Batal</a>
                    </div>
                </form>
            </section>

            <aside class="lg:col-span-2">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                    <h2 class="font-semibold text-gray-900 dark:text-white">Ringkasan</h2>
                    <div class="mt-4 flex gap-3">
                        @if ($product->image_path)
                            <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="h-20 w-20 shrink-0 rounded-xl object-cover">
                        @else
                            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                                {{ $product->storage }}
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $product->name }}</p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $product->conditionLabel() }} &middot; {{ $product->color }} &middot; Baterai {{ $product->battery_health }}%</p>
                            <p class="mt-1 text-sm font-bold text-indigo-600 dark:text-indigo-400">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <dl class="mt-5 space-y-2 border-t border-gray-200 pt-4 text-sm dark:border-gray-800">
                        <div class="flex justify-between gap-3">
                            <dt class="text-gray-500 dark:text-gray-400">Harga produk</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-gray-500 dark:text-gray-400">Ongkos kirim</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">Rp {{ number_format($shippingCost, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3 border-t border-gray-200 pt-3 dark:border-gray-800">
                            <dt class="font-semibold text-gray-900 dark:text-white">Total</dt>
                            <dd class="text-lg font-bold text-indigo-600 dark:text-indigo-400">Rp {{ number_format((float) $product->price + $shippingCost, 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300">{{ strtoupper(substr($product->seller->name, 0, 1)) }}</span>
                        Dijual oleh {{ $product->seller->name }}
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
