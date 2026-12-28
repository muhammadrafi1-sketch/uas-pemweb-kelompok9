<x-app-layout title="Hasil Pencarian">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Pencarian global</p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                @if ($search !== '')
                    Hasil untuk "{{ $search }}"
                @else
                    Cari produk atau pesanan
                @endif
            </h1>
        </div>

        <form action="{{ route('search') }}" method="GET" class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input name="q" value="{{ $search }}" placeholder="Masukkan kata kunci..." class="w-full rounded-xl border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
            <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Cari</button>
        </form>

        @if ($search === '')
            <div class="mt-8 rounded-2xl border border-dashed border-gray-300 p-10 text-center text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400">
                Masukkan minimal satu kata kunci untuk mulai mencari.
            </div>
        @else
            <section class="mt-8">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Produk</h2>
                    <span class="text-sm text-gray-500 dark:text-gray-400">{{ $products->total() }} hasil</span>
                </div>

                @if ($products->isEmpty())
                    <div class="mt-4 rounded-2xl border border-dashed border-gray-300 p-8 text-center text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400">Tidak ada produk yang cocok.</div>
                @else
                    <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                    <div class="mt-6">{{ $products->links() }}</div>
                @endif
            </section>

            @auth
                <section class="mt-10">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Pesanan</h2>
                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $orders->total() }} hasil</span>
                    </div>

                    @if ($orders->isEmpty())
                        <div class="mt-4 rounded-2xl border border-dashed border-gray-300 p-8 text-center text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400">Tidak ada pesanan yang cocok.</div>
                    @else
                        <div class="mt-5 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-800/60 dark:text-gray-400">
                                        <tr>
                                            <th class="px-4 py-3">Nomor</th>
                                            <th class="px-4 py-3">Produk</th>
                                            <th class="px-4 py-3">Status</th>
                                            <th class="px-4 py-3">Total</th>
                                            <th class="px-4 py-3"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                        @foreach ($orders as $order)
                                            <tr>
                                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $order->order_number }}</td>
                                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $order->product->name }}</td>
                                                <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span></td>
                                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                                <td class="px-4 py-3 text-right"><a href="{{ route('orders.show', $order) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Detail</a></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="mt-6">{{ $orders->links() }}</div>
                    @endif
                </section>
            @endauth
        @endif
    </div>
</x-app-layout>
