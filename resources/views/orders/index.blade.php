<x-app-layout title="Riwayat Pesanan">
    <div class="container-page py-10 sm:py-14">
        <div class="border-b border-line pb-8">
            <p class="eyebrow">Transaksi</p>
            <h1 class="page-title mt-4">Riwayat pesanan.</h1>
            <p class="mt-4 max-w-lg text-[15px] leading-7 text-ink-soft">
                Filter berdasarkan tanggal dan status untuk melihat histori transaksi.
            </p>
        </div>

        <form method="GET" action="{{ route('orders.index') }}" class="mt-8 grid gap-4 md:grid-cols-12 md:items-end">
            <div class="md:col-span-3">
                <label for="q" class="field-label">Cari</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nomor pesanan atau produk" class="input input-sm">
            </div>
            <div class="md:col-span-3">
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="input input-sm">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Order::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="from" class="field-label">Dari tanggal</label>
                <input id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="input input-sm">
            </div>
            <div class="md:col-span-2">
                <label for="to" class="field-label">Sampai tanggal</label>
                <input id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="input input-sm">
            </div>
            <div class="flex items-center gap-2 md:col-span-2 md:justify-end">
                <button type="submit" class="btn-primary btn-sm">Terapkan</button>
                <a href="{{ route('orders.index') }}" class="btn-quiet btn-sm px-2.5">Reset</a>
            </div>
        </form>

        <div class="table-shell mt-8">
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead class="table-head">
                        <tr>
                            <th class="th">Nomor</th>
                            <th class="th">Produk</th>
                            <th class="th">Pembeli</th>
                            <th class="th">Admin Pengelola</th>
                            <th class="th">Tanggal</th>
                            <th class="th">Status</th>
                            <th class="th">Total</th>
                            <th class="th"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($orders as $order)
                            <tr class="transition hover:bg-surface-alt/40">
                                <td class="td whitespace-nowrap text-[13px] font-semibold text-ink">{{ $order->order_number }}</td>
                                <td class="td text-ink">{{ $order->product->name }}</td>
                                <td class="td text-ink-soft">{{ $order->buyer->name }}</td>
                                <td class="td text-ink-soft">{{ $order->seller->name }}</td>
                                <td class="td whitespace-nowrap text-[13px] text-ink-faint">{{ $order->ordered_at?->format('d M Y') }}</td>
                                <td class="td"><span class="badge {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span></td>
                                <td class="td whitespace-nowrap text-ink-soft">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                <td class="td text-right"><a href="{{ route('orders.show', $order) }}" class="link text-[13px]">Detail</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-12 text-center text-sm text-ink-faint">Belum ada pesanan yang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-10">{{ $orders->links() }}</div>
    </div>
</x-app-layout>
