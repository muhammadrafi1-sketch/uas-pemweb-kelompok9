<x-app-layout :title="'Pesanan '.$order->order_number">
    @php($currentUser = auth()->user())

    <div class="container-page py-8 sm:py-10">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div>
                <a href="{{ route('orders.index') }}" class="link-quiet text-[13px]">&larr; Kembali ke riwayat pesanan</a>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">{{ $order->order_number }}</h1>
                    <span class="badge {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span>
                </div>
                <p class="mt-2 text-sm text-ink-faint">
                    Dibuat {{ $order->ordered_at?->format('d M Y H:i') }} &middot; {{ $order->product->name }}
                </p>
            </div>

            @if ($currentUser->isBuyer() && in_array($order->status, [\App\Models\Order::STATUS_PENDING_PAYMENT, \App\Models\Order::STATUS_WAITING_VERIFICATION], true))
                <div x-data="{ open: false }" class="shrink-0">
                    <button type="button" @click="open = true" class="btn-outline-danger btn-sm">Batalkan Pesanan</button>

                    <div x-show="open" x-cloak class="dialog-overlay" @keydown.escape.window="open = false">
                        <div @click.outside="open = false" class="dialog-panel">
                            <h2 class="text-lg font-bold text-ink">Batalkan pesanan?</h2>
                            <p class="mt-2 text-sm leading-6 text-ink-soft">Pesanan akan dibatalkan dan produk kembali tersedia. Tindakan ini tidak dapat dibatalkan.</p>
                            <div class="mt-6 flex justify-end gap-3">
                                <button type="button" @click="open = false" class="btn-secondary btn-sm">Tutup</button>
                                <form method="POST" action="{{ route('orders.cancel', $order) }}">
                                    @csrf
                                    @method('patch')
                                    <button type="submit" class="btn-danger btn-sm">Ya, batalkan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="mt-6 grid items-start gap-6 lg:grid-cols-12">
            <section class="space-y-6 lg:col-span-8">
                <div class="card-pad sm:p-6">
                    <h2 class="text-base font-bold text-ink">Produk</h2>

                    <div class="mt-4 flex flex-col gap-4 sm:flex-row">
                        <x-product-visual :product="$order->product" compact class="h-24 w-24 shrink-0 overflow-hidden rounded-xl border border-line bg-surface-alt sm:h-28 sm:w-28" />
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('products.show', $order->product) }}" class="text-lg font-bold leading-snug text-ink transition hover:text-accent">{{ $order->product->name }}</a>
                            <p class="mt-1.5 text-xs text-ink-faint">
                                {{ $order->product->conditionLabel() }} &middot; {{ $order->product->color }} &middot; Baterai {{ $order->product->battery_health }}%
                            </p>
                            <p class="mt-2.5 text-lg font-extrabold tracking-tight text-ink">Rp {{ number_format((float) $order->product->price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <dl class="mt-5 space-y-2.5 border-t border-line pt-4 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-ink-soft">Ongkos kirim</dt>
                            <dd class="font-medium text-ink">Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-3 border-t border-line pt-4">
                            <dt class="font-semibold text-ink">Total tagihan</dt>
                            <dd class="text-xl font-extrabold tracking-tight text-ink">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 grid gap-5 border-t border-line pt-5 text-sm sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-semibold text-ink-faint">Alamat pengiriman</p>
                            <p class="mt-1.5 leading-6 text-ink-soft">{{ $order->shipping_address }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-ink-faint">Catatan</p>
                            <p class="mt-1.5 leading-6 text-ink-soft">{{ $order->notes ?: '-' }}</p>
                        </div>
                    </div>
                </div>

                @if ($currentUser->isBuyer() && $order->status === \App\Models\Order::STATUS_PENDING_PAYMENT)
                    <div class="card-pad sm:p-6">
                        <h2 class="text-base font-bold text-ink">Kirim Pembayaran</h2>
                        <p class="mt-1.5 text-sm leading-6 text-ink-soft">Unggah bukti transfer/e-wallet, atau pilih COD.</p>

                        <form method="POST" action="{{ route('payments.store', $order) }}" enctype="multipart/form-data" class="mt-5 space-y-5" x-data="{ method: 'bank_transfer' }">
                            @csrf
                            <div>
                                <x-input-label for="payment_method" value="Metode pembayaran" />
                                <select id="payment_method" name="payment_method" x-model="method" class="input mt-1">
                                    @foreach (\App\Models\Payment::METHODS as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                            </div>

                            <div x-show="method !== 'cod'" x-cloak>
                                <x-input-label for="proof" value="Bukti pembayaran" />
                                <input id="proof" type="file" name="proof" accept="image/*" class="file-input mt-1">
                                <p class="mt-2 text-xs text-ink-faint">JPG, PNG, atau WEBP maksimal 4 MB.</p>
                                <x-input-error :messages="$errors->get('proof')" class="mt-2" />
                            </div>

                            <button type="submit" class="btn-primary">Kirim Pembayaran</button>
                        </form>
                    </div>
                @endif

                <div class="card-pad sm:p-6">
                    <h2 class="text-base font-bold text-ink">Riwayat Pembayaran</h2>
                    <div class="mt-4 space-y-3">
                        @forelse ($order->payments->sortByDesc('created_at') as $payment)
                            <div class="rounded-xl border border-line p-4">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-ink">{{ $payment->methodLabel() }}</p>
                                        <p class="mt-1 text-xs text-ink-faint">{{ $payment->created_at->format('d M Y H:i') }} &middot; Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</p>
                                    </div>
                                    <span class="badge {{ $payment->statusBadgeClasses() }}">{{ $payment->statusLabel() }}</span>
                                </div>

                                @if ($payment->proof_path)
                                    <a href="{{ Storage::url($payment->proof_path) }}" target="_blank" class="link mt-3 inline-flex text-[13px]">Lihat bukti pembayaran</a>
                                @endif

                                @if ($payment->rejection_reason)
                                    <p class="mt-3 rounded-lg border border-danger/20 bg-danger-soft px-3.5 py-2.5 text-xs leading-5 text-danger">{{ $payment->rejection_reason }}</p>
                                @endif

                                @if ($payment->verifier)
                                    <p class="mt-3 text-xs text-ink-faint">Diverifikasi oleh {{ $payment->verifier->name }} pada {{ $payment->verified_at?->format('d M Y H:i') }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-ink-faint">Belum ada pembayaran yang dikirim.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card-pad sm:p-6">
                    <h2 class="text-base font-bold text-ink">Riwayat Status</h2>
                    <ol class="relative mt-5 space-y-6 border-l border-line pl-5">
                        @foreach ($order->statusHistories as $history)
                            <li class="relative">
                                <span class="absolute -left-[27px] top-1 h-3 w-3 rounded-full border-2 border-surface bg-accent"></span>
                                <p class="text-sm font-semibold text-ink">{{ $history->statusLabel() }}</p>
                                <p class="mt-1 text-xs text-ink-faint">{{ $history->created_at->format('d M Y H:i') }} &middot; {{ $history->changedBy?->name ?? 'Sistem' }}</p>
                                @if ($history->notes)
                                    <p class="mt-2 text-sm leading-6 text-ink-soft">{{ $history->notes }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </div>

                @if ($currentUser->isBuyer() && $order->canBeReviewed())
                    <div class="card-pad sm:p-6">
                        <h2 class="text-base font-bold text-ink">Beri Ulasan</h2>
                        <p class="mt-1.5 text-sm leading-6 text-ink-soft">Ceritakan pengalaman Anda dengan unit ini.</p>
                        <form method="POST" action="{{ route('reviews.store', $order) }}" class="mt-5 space-y-5">
                            @csrf
                            <div>
                                <x-input-label for="rating" value="Rating" />
                                <select id="rating" name="rating" class="input mt-1">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}" @selected(old('rating') == $i)>{{ $i }} bintang</option>
                                    @endfor
                                </select>
                                <x-input-error :messages="$errors->get('rating')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="comment" value="Komentar" />
                                <textarea id="comment" name="comment" rows="3" class="input mt-1">{{ old('comment') }}</textarea>
                                <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                            </div>
                            <button type="submit" class="btn-primary">Kirim Ulasan</button>
                        </form>
                    </div>
                @endif

                @if ($order->review)
                    <div class="card-pad sm:p-6">
                        <h2 class="text-base font-bold text-ink">Ulasan Anda</h2>
                        <div class="mt-3 flex items-center gap-2 text-sm text-gold" aria-label="Rating {{ $order->review->rating }} dari 5">
                            <span>{{ $order->review->rating }}/5</span>
                            <span aria-hidden="true">★</span>
                        </div>
                        <p class="mt-2 text-[15px] leading-7 text-ink-soft">{{ $order->review->comment }}</p>
                    </div>
                @endif
            </section>

            <aside class="space-y-6 lg:sticky lg:top-24 lg:col-span-4">
                <div class="card-pad text-center">
                    <h2 class="text-base font-bold text-ink">QR Detail Pesanan</h2>
                    <div class="mx-auto mt-4 w-fit rounded-xl border border-line bg-white p-3">
                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(168)->margin(1)->generate(route('orders.show', $order)) !!}
                    </div>
                    <p class="mt-3 text-xs leading-5 text-ink-faint">Pindai untuk membuka detail pesanan ini. QR ini bukan untuk pembayaran.</p>
                </div>

                <div class="card-pad">
                    <h2 class="text-base font-bold text-ink">Pihak Transaksi</h2>
                    <div class="mt-4 space-y-4 text-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent-soft text-xs font-bold text-accent">{{ strtoupper(substr($order->buyer->name, 0, 1)) }}</span>
                            <div class="min-w-0">
                                <p class="text-xs text-ink-faint">Pembeli</p>
                                <p class="truncate font-semibold text-ink">{{ $order->buyer->name }}</p>
                                <p class="truncate text-xs text-ink-faint">{{ '@'.$order->buyer->username }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 border-t border-line pt-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent-soft text-xs font-bold text-accent">{{ strtoupper(substr($order->seller->name, 0, 1)) }}</span>
                            <div class="min-w-0">
                                <p class="text-xs text-ink-faint">Admin Pengelola</p>
                                <p class="truncate font-semibold text-ink">{{ $order->seller->name }}</p>
                                <p class="truncate text-xs text-ink-faint">{{ '@'.$order->seller->username }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($currentUser->isAdmin() && $order->allowedNextStatuses() !== [])
                    <div class="card-pad">
                        <h2 class="text-base font-bold text-ink">Update Status</h2>
                        <form method="POST" action="{{ route('orders.update-status', $order) }}" class="mt-4 space-y-4">
                            @csrf
                            @method('patch')
                            <div>
                                <x-input-label for="status" value="Status baru" />
                                <select id="status" name="status" class="input mt-1">
                                    @foreach ($order->allowedNextStatuses() as $status)
                                        <option value="{{ $status }}">{{ \App\Models\Order::STATUSES[$status] }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="notes" value="Catatan" />
                                <textarea id="notes" name="notes" rows="2" class="input mt-1"></textarea>
                            </div>
                            <button type="submit" class="btn-primary w-full">Simpan Status</button>
                        </form>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
