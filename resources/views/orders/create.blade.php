<x-app-layout title="Ajukan Pesanan">
    <div class="container-page py-8 sm:py-10">
        <div>
            <h1 class="page-title">Ajukan Pesanan</h1>
            <p class="mt-2 max-w-xl text-sm leading-6 text-ink-soft">
                Periksa detail produk dan lengkapi alamat pengiriman.
            </p>
        </div>

        <div class="mt-6 grid items-start gap-6 lg:grid-cols-12">
            <section class="lg:col-span-7">
                <form method="POST" action="{{ route('orders.store') }}" class="card-pad space-y-5 sm:p-7">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div>
                        <x-input-label for="shipping_address" value="Alamat pengiriman" />
                        <textarea id="shipping_address" name="shipping_address" rows="4" class="input mt-1" required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                        <x-input-error :messages="$errors->get('shipping_address')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="notes" value="Catatan untuk admin (opsional)" />
                        <textarea id="notes" name="notes" rows="3" class="input mt-1" placeholder="Contoh: mohon packing bubble wrap tambahan.">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                    </div>

                    <div class="rounded-xl border border-accent/20 bg-accent-soft p-4 text-sm leading-6 text-accent">
                        Pesanan akan berstatus <strong class="font-semibold">Menunggu Pembayaran</strong>. Setelah pesanan dibuat, unggah bukti pembayaran pada halaman detail pesanan.
                    </div>

                    <div class="flex flex-wrap gap-3 border-t border-line pt-5">
                        <button type="submit" class="btn-primary">Buat Pesanan</button>
                        <a href="{{ route('products.show', $product) }}" class="btn-secondary">Batal</a>
                    </div>
                </form>
            </section>

            <aside class="lg:sticky lg:top-24 lg:col-span-5">
                <div class="card overflow-hidden">
                    <div class="border-b border-line px-5 py-4">
                        <h2 class="text-sm font-bold text-ink">Ringkasan Pesanan</h2>
                    </div>

                    <div class="p-5">
                        <a href="{{ route('products.show', $product) }}" class="group block">
                            <div class="aspect-[16/9] overflow-hidden rounded-xl bg-surface-alt">
                                <x-product-visual :product="$product" compact class="transition duration-500 group-hover:scale-[1.03]" />
                            </div>
                            <div class="mt-4 flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="text-base font-bold leading-snug text-ink transition group-hover:text-accent">{{ $product->name }}</h3>
                                    <p class="mt-1.5 text-xs leading-5 text-ink-faint">
                                        {{ $product->conditionLabel() }} &middot; {{ $product->color }} &middot; Baterai {{ $product->battery_health }}%
                                    </p>
                                </div>
                                <p class="shrink-0 whitespace-nowrap text-sm font-bold text-ink">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                            </div>
                        </a>

                        <dl class="mt-5 space-y-2.5 border-t border-line pt-5 text-sm">
                            <div class="flex justify-between gap-3">
                                <dt class="text-ink-soft">Harga produk</dt>
                                <dd class="font-medium text-ink">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-ink-soft">Ongkos kirim</dt>
                                <dd class="font-medium text-ink">Rp {{ number_format($shippingCost, 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-3 border-t border-line pt-4">
                                <dt class="font-semibold text-ink">Total</dt>
                                <dd class="text-xl font-extrabold tracking-tight text-ink">Rp {{ number_format((float) $product->price + $shippingCost, 0, ',', '.') }}</dd>
                            </div>
                        </dl>

                        <div class="mt-5 flex items-center gap-2.5 border-t border-line pt-4 text-sm text-ink-soft">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-accent-soft text-[11px] font-bold text-accent">{{ strtoupper(substr($product->seller->name, 0, 1)) }}</span>
                            Dikelola oleh <span class="font-semibold text-ink">{{ $product->seller->name }}</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
