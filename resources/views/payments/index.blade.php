<x-app-layout title="Verifikasi Pembayaran">
    <div class="container-page py-8 sm:py-10">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <h1 class="page-title">Validasi Pembayaran</h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-ink-soft">Periksa bukti bayar lalu verifikasi atau tolak transaksi.</p>
            </div>
            <p class="shrink-0 text-sm text-ink-faint"><span class="font-semibold text-ink">{{ $payments->total() }}</span> pembayaran</p>
        </div>

        <form method="GET" action="{{ route('payments.index') }}" class="card mt-6 grid gap-4 p-4 sm:p-5 md:grid-cols-12 md:items-end">
            <div class="md:col-span-3">
                <label for="q" class="field-label">Cari</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nomor pesanan atau pembeli" class="input input-sm">
            </div>
            <div class="md:col-span-3">
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="input input-sm">
                    <option value="">Semua status</option>
                    <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Menunggu</option>
                    <option value="verified" @selected(($filters['status'] ?? '') === 'verified')>Terverifikasi</option>
                    <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Ditolak</option>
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
                <a href="{{ route('payments.index') }}" class="btn-quiet btn-sm">Reset</a>
            </div>
        </form>

        <div class="table-shell mt-6">
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead class="table-head">
                        <tr>
                            <th class="th">Pesanan</th>
                            <th class="th">Pembeli</th>
                            <th class="th">Metode</th>
                            <th class="th">Nominal</th>
                            <th class="th">Bukti</th>
                            <th class="th">Status</th>
                            <th class="th">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($payments as $payment)
                            <tr x-data="{ verifyOpen: false, rejectOpen: false, deleteOpen: false }" class="transition hover:bg-surface-alt/60">
                                <td class="td">
                                    <a href="{{ route('orders.show', $payment->order) }}" class="link text-[13px]">{{ $payment->order->order_number }}</a>
                                    <p class="mt-1 text-xs text-ink-faint">{{ $payment->order->product->name }}</p>
                                </td>
                                <td class="td text-ink-soft">{{ $payment->order->buyer->name }}</td>
                                <td class="td text-ink-soft">{{ $payment->methodLabel() }}</td>
                                <td class="td whitespace-nowrap text-ink-soft">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                <td class="td">
                                    @if ($payment->proof_path)
                                        <a href="{{ Storage::url($payment->proof_path) }}" target="_blank" class="link text-[13px]">Lihat</a>
                                    @else
                                        <span class="text-xs text-ink-faint">-</span>
                                    @endif
                                </td>
                                <td class="td"><span class="badge {{ $payment->statusBadgeClasses() }}">{{ $payment->statusLabel() }}</span></td>
                                <td class="td">
                                    @if ($payment->status === \App\Models\Payment::STATUS_PENDING)
                                        <div class="flex flex-wrap gap-2">
                                            <button type="button" @click="verifyOpen = true" class="btn-primary btn-sm">Verifikasi</button>
                                            <button type="button" @click="rejectOpen = true" class="btn-outline-danger btn-sm">Tolak</button>
                                        </div>

                                        <div x-show="verifyOpen" x-cloak class="dialog-overlay" @keydown.escape.window="verifyOpen = false">
                                            <div @click.outside="verifyOpen = false" class="dialog-panel">
                                                <h2 class="text-lg font-bold text-ink">Verifikasi pembayaran?</h2>
                                                <p class="mt-2 text-sm leading-6 text-ink-soft">Pembayaran sebesar Rp {{ number_format((float) $payment->amount, 0, ',', '.') }} akan ditandai valid dan pesanan diproses.</p>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <button type="button" @click="verifyOpen = false" class="btn-secondary btn-sm">Batal</button>
                                                    <form method="POST" action="{{ route('payments.verify', $payment) }}">
                                                        @csrf
                                                        @method('patch')
                                                        <input type="hidden" name="action" value="verify">
                                                        <button type="submit" class="btn-primary btn-sm">Ya, verifikasi</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="rejectOpen" x-cloak class="dialog-overlay" @keydown.escape.window="rejectOpen = false">
                                            <div @click.outside="rejectOpen = false" class="dialog-panel">
                                                <h2 class="text-lg font-bold text-ink">Tolak pembayaran</h2>
                                                <form method="POST" action="{{ route('payments.verify', $payment) }}" class="mt-4">
                                                    @csrf
                                                    @method('patch')
                                                    <input type="hidden" name="action" value="reject">
                                                    <label for="rejection_reason_{{ $payment->id }}" class="field-label">Alasan penolakan</label>
                                                    <textarea id="rejection_reason_{{ $payment->id }}" name="rejection_reason" rows="3" required class="input" placeholder="Contoh: nominal tidak sesuai."></textarea>
                                                    <div class="mt-6 flex justify-end gap-3">
                                                        <button type="button" @click="rejectOpen = false" class="btn-secondary btn-sm">Batal</button>
                                                        <button type="submit" class="btn-danger btn-sm">Tolak Pembayaran</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs text-ink-faint">{{ $payment->verifier?->name ?? '-' }}</span>
                                        @can('delete-payments')
                                            @if ($payment->status === \App\Models\Payment::STATUS_REJECTED)
                                                <button type="button" @click="deleteOpen = true" class="ml-3.5 text-[13px] font-semibold text-danger hover:underline">Hapus</button>

                                                <div x-show="deleteOpen" x-cloak class="dialog-overlay" @keydown.escape.window="deleteOpen = false">
                                                    <div @click.outside="deleteOpen = false" class="dialog-panel">
                                                        <h2 class="text-lg font-bold text-ink">Hapus pembayaran?</h2>
                                                        <p class="mt-2 text-sm leading-6 text-ink-soft">Catatan pembayaran yang ditolak untuk pesanan {{ $payment->order->order_number }} akan dihapus permanen.</p>
                                                        <div class="mt-6 flex justify-end gap-3">
                                                            <button type="button" @click="deleteOpen = false" class="btn-secondary btn-sm">Batal</button>
                                                            <form method="POST" action="{{ route('payments.destroy', $payment) }}">
                                                                @csrf
                                                                @method('delete')
                                                                <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-12 text-center text-sm text-ink-faint">Belum ada data pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8">{{ $payments->links() }}</div>
    </div>
</x-app-layout>
