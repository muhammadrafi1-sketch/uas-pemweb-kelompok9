<x-app-layout title="Ajukan Pesanan">
    <div class="container-page py-10 sm:py-14">
        <div class="border-b border-line pb-8">
            <p class="eyebrow">Checkout</p>
            <h1 class="page-title mt-4">Ajukan pesanan.</h1>
            <p class="mt-4 max-w-lg text-[15px] leading-7 text-ink-soft">
                Periksa detail produk dan lengkapi alamat pengiriman.
            </p>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-12">
            <section class="lg:col-span-7">
                <form method="POST" action="{{ route('orders.store') }}" class="card-pad space-y-5 sm:p-8">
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

                    <div class="border-l-2 border-gold/60 bg-gold/5 py-1 pl-4 text-[13.5px] leading-6 text-ink-soft">
                        Pesanan akan berstatus <strong class="font-semibold text-ink">Menunggu Pembayaran</strong>. Setelah pesanan dibuat, unggah bukti pembayaran pada halaman detail pesanan.
                    </div>

                    <div class="flex flex-wrap gap-3 border-t border-line pt-5">
                        <button type="submit" class="btn-primary">Buat Pesanan</button>
                        <a href="{{ route('products.show', $product) }}" class="btn-secondary">Batal</a>
                    </div>
                </form>
            </section>

            <aside class="lg:col-span-5">
                <div class="card overflow-hidden">
                    <div class="border-b border-line px-6 py-4">
                        <p class="eyebrow-plain">Ringkasan pesanan</p>
                    </div>

                    <div class="p-6">
                        <a href="{{ route('products.show', $product) }}" class="group block">
                            <div class="aspect-[16/9] overflow-hidden rounded-lg border border-line">
                                <x-product-visual :product="$product" compact class="transition duration-500 group-hover:scale-[1.02]" />
                            </div>
                            <div class="mt-4 flex items-start justify-between gap-4">
                                <div>
                                    <h2 class="font-display text-2xl leading-none text-ink decoration-accent/40 underline-offset-4 group-hover:underline">{{ $product->name }}</h2>
                                    <p class="mt-2 text-[13px] text-ink-faint">
                                        {{ $product->conditionLabel() }} &middot; {{ $product->color }} &middot; Baterai {{ $product->battery_health }}%
                                    </p>
                                </div>
                                <p class="shrink-0 whitespace-nowrap text-sm font-semibold text-ink">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                            </div>
                        </a>

                        <dl class="mt-6 space-y-2.5 border-t border-line pt-5 text-sm">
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
                                <dd class="font-display text-[30px] leading-none text-ink">Rp {{ number_format((float) $product->price + $shippingCost, 0, ',', '.') }}</dd>
                            </div>
                        </dl>

                        <div class="mt-5 flex items-center gap-2.5 border-t border-line pt-5 text-[13px] text-ink-soft">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-line bg-accent-soft text-[10px] font-semibold text-accent">{{ strtoupper(substr($product->seller->name, 0, 1)) }}</span>
                            Dikelola oleh <span class="font-medium text-ink">{{ $product->seller->name }}</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
