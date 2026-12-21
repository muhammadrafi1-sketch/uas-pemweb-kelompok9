<x-app-layout :title="'Pesanan '.$order->order_number">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $order->order_number }}</h1>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span>
                </div>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Dibuat {{ $order->ordered_at?->format('d M Y H:i') }} &middot; {{ $order->product->name }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('orders.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Kembali</a>
                @if (auth()->user()->isBuyer() && in_array($order->status, [\App\Models\Order::STATUS_PENDING_PAYMENT, \App\Models\Order::STATUS_WAITING_VERIFICATION], true))
                    <div x-data="{ open: false }">
                        <button type="button" @click="open = true" class="rounded-lg border border-rose-300 px-4 py-2 text-sm font-medium text-rose-700 hover:bg-rose-50 dark:border-rose-900 dark:text-rose-400 dark:hover:bg-rose-950/40">Batalkan Pesanan</button>
                        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 p-4">
                            <div @click.outside="open = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900">
                                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Batalkan pesanan?</h2>
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Pesanan akan dibatalkan dan produk kembali tersedia. Tindakan ini tidak dapat dibatalkan.</p>
                                <div class="mt-6 flex justify-end gap-3">
                                    <button type="button" @click="open = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-200">Tutup</button>
                                    <form method="POST" action="{{ route('orders.cancel', $order) }}">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">Ya, batalkan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <section class="space-y-6 lg:col-span-2">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                    <h2 class="font-semibold text-gray-900 dark:text-white">Produk</h2>
                    <div class="mt-4 flex flex-col gap-4 sm:flex-row">
                        @if ($order->product->image_path)
                            <img src="{{ Storage::url($order->product->image_path) }}" alt="{{ $order->product->name }}" class="h-24 w-24 shrink-0 rounded-xl object-cover">
                        @else
                            <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-sm font-bold text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                                {{ $order->product->storage }}
                            </div>
                        @endif
                        <div class="flex-1">
                            <a href="{{ route('products.show', $order->product) }}" class="font-semibold text-gray-900 hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400">{{ $order->product->name }}</a>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $order->product->conditionLabel() }} &middot; {{ $order->product->color }} &middot; Baterai {{ $order->product->battery_health }}%</p>
                            <p class="mt-2 text-lg font-bold text-gray-900 dark:text-white">Rp {{ number_format((float) $order->product->price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <dl class="mt-5 space-y-2 border-t border-gray-200 pt-4 text-sm dark:border-gray-800">
                        <div class="flex justify-between gap-3"><dt class="text-gray-500 dark:text-gray-400">Ongkos kirim</dt><dd class="font-medium text-gray-900 dark:text-white">Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</dd></div>
                        <div class="flex justify-between gap-3 border-t border-gray-200 pt-2 dark:border-gray-800"><dt class="font-semibold text-gray-900 dark:text-white">Total tagihan</dt><dd class="text-lg font-bold text-indigo-600 dark:text-indigo-400">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</dd></div>
                    </dl>

                    <div class="mt-5 grid gap-4 border-t border-gray-200 pt-4 text-sm dark:border-gray-800 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Alamat pengiriman</p>
                            <p class="mt-1 text-gray-700 dark:text-gray-300">{{ $order->shipping_address }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Catatan</p>
                            <p class="mt-1 text-gray-700 dark:text-gray-300">{{ $order->notes ?: '-' }}</p>
                        </div>
                    </div>
                </div>

                @if (auth()->user()->isBuyer() && $order->status === \App\Models\Order::STATUS_PENDING_PAYMENT)
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                        <h2 class="font-semibold text-gray-900 dark:text-white">Kirim pembayaran</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Unggah bukti transfer/e-wallet, atau pilih COD.</p>

                        <form method="POST" action="{{ route('payments.store', $order) }}" enctype="multipart/form-data" class="mt-5 space-y-4" x-data="{ method: 'bank_transfer' }">
                            @csrf
                            <div>
                                <x-input-label for="payment_method" value="Metode pembayaran" />
                                <select id="payment_method" name="payment_method" x-model="method" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                                    @foreach (\App\Models\Payment::METHODS as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                            </div>

                            <div x-show="method !== 'cod'" x-cloak>
                                <x-input-label for="proof" value="Bukti pembayaran" />
                                <input id="proof" type="file" name="proof" accept="image/*" class="mt-1 block w-full rounded-lg border border-gray-300 bg-white text-sm text-gray-700 file:mr-3 file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:file:bg-gray-700">
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">JPG, PNG, atau WEBP maksimal 4 MB.</p>
                                <x-input-error :messages="$errors->get('proof')" class="mt-2" />
                            </div>

                            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Kirim Pembayaran</button>
                        </form>
                    </div>
                @endif

                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                    <h2 class="font-semibold text-gray-900 dark:text-white">Riwayat pembayaran</h2>
                    <div class="mt-4 space-y-3">
                        @forelse ($order->payments->sortByDesc('created_at') as $payment)
                            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $payment->methodLabel() }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $payment->created_at->format('d M Y H:i') }} &middot; Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</p>
                                    </div>
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $payment->statusBadgeClasses() }}">{{ $payment->statusLabel() }}</span>
                                </div>

                                @if ($payment->proof_path)
                                    <a href="{{ Storage::url($payment->proof_path) }}" target="_blank" class="mt-3 inline-flex text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Lihat bukti pembayaran</a>
                                @endif

                                @if ($payment->rejection_reason)
                                    <p class="mt-3 rounded-lg bg-rose-50 p-3 text-xs text-rose-700 dark:bg-rose-950/50 dark:text-rose-300">{{ $payment->rejection_reason }}</p>
                                @endif

                                @if ($payment->verifier)
                                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Diverifikasi oleh {{ $payment->verifier->name }} pada {{ $payment->verified_at?->format('d M Y H:i') }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada pembayaran yang dikirim.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                    <h2 class="font-semibold text-gray-900 dark:text-white">Riwayat status</h2>
                    <ol class="mt-4 space-y-4">
                        @foreach ($order->statusHistories as $history)
                            <li class="flex gap-3">
                                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-indigo-500"></span>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $history->statusLabel() }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $history->created_at->format('d M Y H:i') }} &middot; {{ $history->changedBy?->name ?? 'Sistem' }}</p>
                                    @if ($history->notes)
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ $history->notes }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                @if (auth()->user()->isBuyer() && $order->canBeReviewed())
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                        <h2 class="font-semibold text-gray-900 dark:text-white">Beri ulasan</h2>
                        <form method="POST" action="{{ route('reviews.store', $order) }}" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <x-input-label for="rating" value="Rating" />
                                <select id="rating" name="rating" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}">{{ $i }} bintang</option>
                                    @endfor
                                </select>
                                <x-input-error :messages="$errors->get('rating')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="comment" value="Komentar" />
                                <textarea id="comment" name="comment" rows="3" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">{{ old('comment') }}</textarea>
                                <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                            </div>
                            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Kirim Ulasan</button>
                        </form>
                    </div>
                @endif

                @if ($order->review)
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                        <h2 class="font-semibold text-gray-900 dark:text-white">Ulasan Anda</h2>
                        <div class="mt-3 flex items-center gap-2 text-sm text-amber-500">
                            <span>{{ $order->review->rating }}/5</span>
                            <span>★</span>
                        </div>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ $order->review->comment }}</p>
                    </div>
                @endif
            </section>

            <aside class="space-y-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 text-center dark:border-gray-800 dark:bg-gray-900">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">QR transaksi</p>
                    <div class="mx-auto mt-4 w-44 rounded-xl bg-white p-2">
                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(168)->margin(1)->generate(route('orders.show', $order)) !!}
                    </div>
                    <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">Pindai untuk membuka detail pesanan.</p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                    <h2 class="font-semibold text-gray-900 dark:text-white">Pihak transaksi</h2>
                    <div class="mt-4 space-y-4 text-sm">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Pembeli</p>
                            <p class="mt-1 font-medium text-gray-900 dark:text-white">{{ $order->buyer->name }}</p>
                            <p class="text-xs text-gray-500">@ {{ $order->buyer->username }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Admin Pengelola</p>
                            <p class="mt-1 font-medium text-gray-900 dark:text-white">{{ $order->seller->name }}</p>
                            <p class="text-xs text-gray-500">@ {{ $order->seller->username }}</p>
                        </div>
                    </div>
                </div>

                @if (auth()->user()->isAdmin() && $order->allowedNextStatuses() !== [])
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                        <h2 class="font-semibold text-gray-900 dark:text-white">Update status</h2>
                        <form method="POST" action="{{ route('orders.update-status', $order) }}" class="mt-4 space-y-3">
                            @csrf
                            @method('patch')
                            <div>
                                <x-input-label for="status" value="Status baru" />
                                <select id="status" name="status" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                                    @foreach ($order->allowedNextStatuses() as $status)
                                        <option value="{{ $status }}">{{ \App\Models\Order::STATUSES[$status] }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="notes" value="Catatan" />
                                <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100"></textarea>
                            </div>
                            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan Status</button>
                        </form>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
