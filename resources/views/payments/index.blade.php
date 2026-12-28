<x-app-layout title="Verifikasi Pembayaran">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Admin</p>
                <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">Validasi pembayaran</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Periksa bukti bayar lalu verifikasi atau tolak transaksi.</p>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $payments->total() }} pembayaran</p>
        </div>

        <form method="GET" action="{{ route('payments.index') }}" class="mt-6 grid gap-3 rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900 md:grid-cols-5">
            <div class="md:col-span-2">
                <label for="q" class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Cari</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nomor pesanan atau pembeli" class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            </div>
            <div>
                <label for="status" class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                    <option value="">Semua status</option>
                    <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Menunggu</option>
                    <option value="verified" @selected(($filters['status'] ?? '') === 'verified')>Terverifikasi</option>
                    <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Ditolak</option>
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
                <a href="{{ route('payments.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Reset</a>
            </div>
        </form>

        <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-800/60 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Pesanan</th>
                            <th class="px-4 py-3">Pembeli</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Bukti</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($payments as $payment)
                            <tr x-data="{ verifyOpen: false, rejectOpen: false }">
                                <td class="px-4 py-3">
                                    <a href="{{ route('orders.show', $payment->order) }}" class="font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">{{ $payment->order->order_number }}</a>
                                    <p class="text-xs text-gray-500">{{ $payment->order->product->name }}</p>
                                </td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $payment->order->buyer->name }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $payment->methodLabel() }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-600 dark:text-gray-300">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    @if ($payment->proof_path)
                                        <a href="{{ Storage::url($payment->proof_path) }}" target="_blank" class="font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Lihat</a>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $payment->statusBadgeClasses() }}">{{ $payment->statusLabel() }}</span></td>
                                <td class="px-4 py-3">
                                    @if ($payment->status === \App\Models\Payment::STATUS_PENDING)
                                        <div class="flex flex-wrap gap-2">
                                            <button type="button" @click="verifyOpen = true" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">Verifikasi</button>
                                            <button type="button" @click="rejectOpen = true" class="rounded-lg border border-rose-300 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50 dark:border-rose-900 dark:text-rose-400 dark:hover:bg-rose-950/40">Tolak</button>
                                        </div>

                                        <div x-show="verifyOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 p-4">
                                            <div @click.outside="verifyOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900">
                                                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Verifikasi pembayaran?</h2>
                                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Pembayaran sebesar Rp {{ number_format((float) $payment->amount, 0, ',', '.') }} akan ditandai valid dan pesanan diproses.</p>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <button type="button" @click="verifyOpen = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-200">Batal</button>
                                                    <form method="POST" action="{{ route('payments.verify', $payment) }}">
                                                        @csrf
                                                        @method('patch')
                                                        <input type="hidden" name="action" value="verify">
                                                        <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Ya, verifikasi</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="rejectOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 p-4">
                                            <div @click.outside="rejectOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900">
                                                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Tolak pembayaran</h2>
                                                <form method="POST" action="{{ route('payments.verify', $payment) }}" class="mt-4">
                                                    @csrf
                                                    @method('patch')
                                                    <input type="hidden" name="action" value="reject">
                                                    <label for="rejection_reason_{{ $payment->id }}" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Alasan penolakan</label>
                                                    <textarea id="rejection_reason_{{ $payment->id }}" name="rejection_reason" rows="3" required class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" placeholder="Contoh: nominal tidak sesuai."></textarea>
                                                    <div class="mt-5 flex justify-end gap-3">
                                                        <button type="button" @click="rejectOpen = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-200">Batal</button>
                                                        <button type="submit" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">Tolak Pembayaran</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $payment->verifier?->name ?? '-' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-10 text-center text-gray-500 dark:text-gray-400">Belum ada data pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">{{ $payments->links() }}</div>
    </div>
</x-app-layout>
