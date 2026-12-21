<x-app-layout title="Dashboard">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-indigo-100 text-lg font-bold text-indigo-700 dark:bg-indigo-900/60 dark:text-indigo-300">
                    @if (auth()->user()->photo_path)
                        <img src="{{ Storage::url(auth()->user()->photo_path) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @endif
                </span>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Dashboard</p>
                    <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">Halo, {{ auth()->user()->name }}</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Anda masuk sebagai
                        <span class="font-semibold text-gray-900 dark:text-white">{{ auth()->user()->roleLabel() }}</span>.
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                @if (auth()->user()->isBuyer())
                    <a href="{{ route('products.index') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Cari Produk</a>
                @endif
                @if (auth()->user()->canManageProducts())
                    <a href="{{ route('products.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Tambah Produk</a>
                @endif
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('payments.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Verifikasi Pembayaran</a>
                @endif
            </div>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stats as $label => $value)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">
                        @if (in_array($label, ['Pendapatan', 'Total Belanja'], true))
                            Rp {{ number_format((float) $value, 0, ',', '.') }}
                        @else
                            {{ number_format((float) $value, 0, ',', '.') }}
                        @endif
                    </p>
                </div>
            @endforeach
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            <section class="lg:col-span-2">
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4 dark:border-gray-800">
                        <h2 class="font-semibold text-gray-900 dark:text-white">Pesanan terbaru</h2>
                        <a href="{{ route('orders.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Lihat semua</a>
                    </div>

                    @if ($latestOrders->isEmpty())
                        <div class="p-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada pesanan.</div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-800/60 dark:text-gray-400">
                                    <tr>
                                        <th class="px-5 py-3">Produk</th>
                                        <th class="px-5 py-3">Status</th>
                                        <th class="px-5 py-3">Total</th>
                                        <th class="px-5 py-3"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                    @foreach ($latestOrders as $order)
                                        <tr>
                                            <td class="px-5 py-3">
                                                <p class="font-medium text-gray-900 dark:text-white">{{ $order->product->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $order->order_number }}</p>
                                            </td>
                                            <td class="px-5 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span></td>
                                            <td class="px-5 py-3 text-gray-600 dark:text-gray-300">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                            <td class="px-5 py-3 text-right"><a href="{{ route('orders.show', $order) }}" class="font-semibold text-indigo-600 dark:text-indigo-400">Detail</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </section>

            <section>
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                    <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-800">
                        <h2 class="font-semibold text-gray-900 dark:text-white">Ulasan terbaru</h2>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($latestReviews as $review)
                            <div class="p-5">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $review->reviewer->name }}</p>
                                    <span class="text-xs text-amber-500">{{ $review->rating }}/5 ★</span>
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $review->product->name }}</p>
                                <p class="mt-2 line-clamp-2 text-sm text-gray-600 dark:text-gray-300">{{ $review->comment }}</p>
                            </div>
                        @empty
                            <div class="p-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada ulasan.</div>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
