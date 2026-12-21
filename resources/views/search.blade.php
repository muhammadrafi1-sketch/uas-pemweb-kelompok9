<x-app-layout title="Hasil Pencarian">
    <div class="container-page py-10 sm:py-14">
        <div class="border-b border-line pb-8">
            <p class="eyebrow">Pencarian</p>
            <h1 class="page-title mt-4">
                @if ($search !== '')
                    Hasil untuk &ldquo;{{ $search }}&rdquo;
                @else
                    Cari produk atau pesanan.
                @endif
            </h1>
        </div>

        <form action="{{ route('search') }}" method="GET" class="mt-8 flex max-w-2xl flex-col gap-3 sm:flex-row">
            <label for="search-q" class="sr-only">Kata kunci</label>
            <input id="search-q" name="q" value="{{ $search }}" placeholder="Masukkan kata kunci..." class="input">
            <button type="submit" class="btn-primary shrink-0">Cari</button>
        </form>

        @if ($search === '')
            <div class="empty-state mt-8">
                <p class="text-sm text-ink-soft">Masukkan minimal satu kata kunci untuk mulai mencari.</p>
            </div>
        @else
            <section class="mt-12">
                <div class="flex items-baseline justify-between gap-4 border-b border-line pb-4">
                    <h2 class="font-display text-3xl leading-none text-ink">Produk</h2>
                    <span class="text-sm text-ink-faint">{{ $products->total() }} hasil</span>
                </div>

                @if ($products->isEmpty())
                    <div class="empty-state mt-6">
                        <p class="text-sm text-ink-soft">Tidak ada produk yang cocok.</p>
                    </div>
                @else
                    <div class="mt-8 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                    <div class="mt-10">{{ $products->links() }}</div>
                @endif
            </section>

            @auth
                <section class="mt-14">
                    <div class="flex items-baseline justify-between gap-4 border-b border-line pb-4">
                        <h2 class="font-display text-3xl leading-none text-ink">Pesanan</h2>
                        <span class="text-sm text-ink-faint">{{ $orders->total() }} hasil</span>
                    </div>

                    @if ($orders->isEmpty())
                        <div class="empty-state mt-6">
                            <p class="text-sm text-ink-soft">Tidak ada pesanan yang cocok.</p>
                        </div>
                    @else
                        <div class="table-shell mt-6">
                            <div class="overflow-x-auto">
                                <table class="table-base">
                                    <thead class="table-head">
                                        <tr>
                                            <th class="th">Nomor</th>
                                            <th class="th">Produk</th>
                                            <th class="th">Status</th>
                                            <th class="th">Total</th>
                                            <th class="th"><span class="sr-only">Aksi</span></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-line">
                                        @foreach ($orders as $order)
                                            <tr class="transition hover:bg-surface-alt/40">
                                                <td class="td whitespace-nowrap text-[13px] font-semibold text-ink">{{ $order->order_number }}</td>
                                                <td class="td text-ink-soft">{{ $order->product->name }}</td>
                                                <td class="td"><span class="badge {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span></td>
                                                <td class="td whitespace-nowrap text-ink-soft">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                                <td class="td text-right"><a href="{{ route('orders.show', $order) }}" class="link text-[13px]">Detail</a></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="mt-10">{{ $orders->links() }}</div>
                    @endif
                </section>
            @endauth
        @endif
    </div>
</x-app-layout>
