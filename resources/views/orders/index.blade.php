<x-app-layout title="Riwayat Pesanan">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Transaksi</p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">Riwayat pesanan</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Filter berdasarkan tanggal dan status untuk melihat histori transaksi.</p>
        </div>

        <form method="GET" action="{{ route('orders.index') }}" class="mt-6 grid gap-3 rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900 md:grid-cols-5">
            <div class="md:col-span-2">
                <label for="q" class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Cari</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nomor pesanan atau produk" class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            </div>
            <div>
                <label for="status" class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Order::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="from" class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Dari tanggal</label>
                <input id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            </div>
            <div>
                <label for="to" class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Sampai tanggal</label>
                <input id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            </div>
            <div class="flex items-end gap-2 md:col-span-5">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Terapkan</button>
                <a href="{{ route('orders.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Reset</a>
            </div>
        </form>

        <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-800/60 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Nomor</th>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Pembeli</th>
                            <th class="px-4 py-3">Admin Pengelola</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($orders as $order)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $order->order_number }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $order->product->name }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $order->buyer->name }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $order->seller->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-500 dark:text-gray-400">{{ $order->ordered_at?->format('d M Y') }}</td>
                                <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span></td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-600 dark:text-gray-300">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right"><a href="{{ route('orders.show', $order) }}" class="font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Detail</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-gray-500 dark:text-gray-400">Belum ada pesanan yang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
</x-app-layout>
