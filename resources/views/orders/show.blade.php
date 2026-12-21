<x-app-layout :title="'Pesanan '.$order->order_number">
    @php($currentUser = auth()->user())

    <div class="container-page py-10 sm:py-14">
        {{-- Kepala halaman --}}
        <div class="flex flex-col justify-between gap-5 border-b border-line pb-8 sm:flex-row sm:items-start">
            <div>
                <p class="eyebrow">Detail pesanan</p>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <h1 class="font-display text-[38px] leading-none tracking-[-0.015em] text-ink sm:text-[46px]">{{ $order->order_number }}</h1>
                    <span class="badge {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span>
                </div>
                <p class="mt-3 text-sm text-ink-faint">
                    Dibuat {{ $order->ordered_at?->format('d M Y H:i') }} &middot; {{ $order->product->name }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('orders.index') }}" class="btn-secondary btn-sm">Kembali</a>

                @if ($currentUser->isBuyer() && in_array($order->status, [\App\Models\Order::STATUS_PENDING_PAYMENT, \App\Models\Order::STATUS_WAITING_VERIFICATION], true))
                    <div x-data="{ open: false }">
                        <button type="button" @click="open = true" class="btn-outline-danger btn-sm">Batalkan Pesanan</button>

                        <div x-show="open" x-cloak class="dialog-overlay" @keydown.escape.window="open = false">
                            <div @click.outside="open = false" class="dialog-panel">
                                <h2 class="font-display text-2xl leading-none text-ink">Batalkan pesanan?</h2>
                                <p class="mt-3 text-sm leading-6 text-ink-soft">Pesanan akan dibatalkan dan produk kembali tersedia. Tindakan ini tidak dapat dibatalkan.</p>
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
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-12">
            <section class="space-y-6 lg:col-span-8">
                {{-- Produk --}}
                <div class="card-pad sm:p-7">
                    <p class="eyebrow-plain">Produk</p>

                    <div class="mt-5 flex flex-col gap-5 sm:flex-row">
                        <x-product-visual :product="$order->product" compact class="h-28 w-28 shrink-0 overflow-hidden rounded-lg border border-line sm:h-32 sm:w-32" />
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('products.show', $order->product) }}" class="font-display text-[26px] leading-tight text-ink decoration-accent/40 underline-offset-4 hover:underline">{{ $order->product->name }}</a>
                            <p class="mt-2 text-[13px] text-ink-faint">
                                {{ $order->product->conditionLabel() }} &middot; {{ $order->product->color }} &middot; Baterai {{ $order->product->battery_health }}%
                            </p>
                            <p class="mt-3 text-lg font-semibold tracking-[-0.01em] text-ink">Rp {{ number_format((float) $order->product->price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <dl class="mt-6 space-y-2.5 border-t border-line pt-5 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-ink-soft">Ongkos kirim</dt>
                            <dd class="font-medium text-ink">Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-3 border-t border-line pt-4">
                            <dt class="font-semibold text-ink">Total tagihan</dt>
                            <dd class="font-display text-[30px] leading-none text-ink">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6 grid gap-5 border-t border-line pt-5 text-sm sm:grid-cols-2">
                        <div>
                            <p class="eyebrow-plain">Alamat pengiriman</p>
                            <p class="mt-2 leading-6 text-ink-soft">{{ $order->shipping_address }}</p>
                        </div>
                        <div>
                            <p class="eyebrow-plain">Catatan</p>
                            <p class="mt-2 leading-6 text-ink-soft">{{ $order->notes ?: '-' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Form pembayaran --}}
                @if ($currentUser->isBuyer() && $order->status === \App\Models\Order::STATUS_PENDING_PAYMENT)
                    <div class="card-pad sm:p-7">
                        <h2 class="font-display text-[28px] leading-none text-ink">Kirim pembayaran</h2>
                        <p class="mt-3 text-sm leading-6 text-ink-soft">Unggah bukti transfer/e-wallet, atau pilih COD.</p>

                        <form method="POST" action="{{ route('payments.store', $order) }}" enctype="multipart/form-data" class="mt-6 space-y-5" x-data="{ method: 'bank_transfer' }">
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
                                <input id="proof" type="file" name="proof" accept="image/*" class="mt-1 block w-full text-sm text-ink-soft file:mr-3 file:rounded-md file:border-0 file:bg-surface-alt file:px-3.5 file:py-2 file:text-[13px] file:font-medium file:text-ink hover:file:bg-line/60">
                                <p class="mt-2 text-xs text-ink-faint">JPG, PNG, atau WEBP maksimal 4 MB.</p>
                                <x-input-error :messages="$errors->get('proof')" class="mt-2" />
                            </div>

                            <button type="submit" class="btn-primary">Kirim Pembayaran</button>
                        </form>
                    </div>
                @endif

                {{-- Riwayat pembayaran --}}
                <div class="card-pad sm:p-7">
                    <h2 class="font-display text-[28px] leading-none text-ink">Riwayat pembayaran</h2>
                    <div class="mt-5 space-y-3">
                        @forelse ($order->payments->sortByDesc('created_at') as $payment)
                            <div class="rounded-lg border border-line p-4 sm:p-5">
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
                                    <p class="mt-3 rounded-md border border-danger/20 bg-danger-soft px-3.5 py-2.5 text-xs leading-5 text-danger">{{ $payment->rejection_reason }}</p>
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

                {{-- Riwayat status --}}
                <div class="card-pad sm:p-7">
                    <h2 class="font-display text-[28px] leading-none text-ink">Riwayat status</h2>
                    <ol class="relative mt-6 space-y-6 before:absolute before:bottom-2 before:left-[5px] before:top-2 before:w-px before:bg-line">
                        @foreach ($order->statusHistories as $history)
                            <li class="relative flex gap-4">
                                <span class="relative z-10 mt-1.5 h-[11px] w-[11px] shrink-0 rounded-full border-2 border-surface bg-accent"></span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-ink">{{ $history->statusLabel() }}</p>
                                    <p class="mt-1 text-xs text-ink-faint">{{ $history->created_at->format('d M Y H:i') }} &middot; {{ $history->changedBy?->name ?? 'Sistem' }}</p>
                                    @if ($history->notes)
                                        <p class="mt-2 text-sm leading-6 text-ink-soft">{{ $history->notes }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                {{-- Form ulasan --}}
                @if ($currentUser->isBuyer() && $order->canBeReviewed())
                    <div class="card-pad sm:p-7">
                        <h2 class="font-display text-[28px] leading-none text-ink">Beri ulasan</h2>
                        <p class="mt-3 text-sm leading-6 text-ink-soft">Ceritakan pengalaman Anda dengan unit ini.</p>
                        <form method="POST" action="{{ route('reviews.store', $order) }}" class="mt-6 space-y-5">
                            @csrf
                            <div>
                                <x-input-label for="rating" value="Rating" />
                                <select id="rating" name="rating" class="input mt-1">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}">{{ $i }} bintang</option>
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

                {{-- Ulasan yang sudah ada --}}
                @if ($order->review)
                    <div class="card-pad sm:p-7">
                        <h2 class="font-display text-[28px] leading-none text-ink">Ulasan Anda</h2>
                        <div class="mt-4 flex items-center gap-2 text-sm text-gold" aria-label="Rating {{ $order->review->rating }} dari 5">
                            <span>{{ $order->review->rating }}/5</span>
                            <span aria-hidden="true">★</span>
                        </div>
                        <p class="mt-3 text-[15px] leading-7 text-ink-soft">{{ $order->review->comment }}</p>
                    </div>
                @endif
            </section>

            {{-- Sidebar --}}
            <aside class="space-y-6 lg:sticky lg:top-28 lg:col-span-4 lg:self-start">
                <div class="card-pad text-center">
                    <p class="eyebrow-plain">QR transaksi</p>
                    <div class="mx-auto mt-4 w-fit rounded-lg border border-line bg-white p-3">
                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(168)->margin(1)->generate(route('orders.show', $order)) !!}
                    </div>
                    <p class="mt-4 text-xs leading-5 text-ink-faint">Pindai untuk membuka detail pesanan.</p>
                </div>

                <div class="card-pad">
                    <h2 class="font-display text-2xl leading-none text-ink">Pihak transaksi</h2>
                    <div class="mt-5 space-y-5 text-sm">
                        <div>
                            <p class="eyebrow-plain">Pembeli</p>
                            <p class="mt-1.5 font-medium text-ink">{{ $order->buyer->name }}</p>
                            <p class="mt-0.5 text-xs text-ink-faint">{{ '@'.$order->buyer->username }}</p>
                        </div>
                        <div class="border-t border-line pt-4">
                            <p class="eyebrow-plain">Admin Pengelola</p>
                            <p class="mt-1.5 font-medium text-ink">{{ $order->seller->name }}</p>
                            <p class="mt-0.5 text-xs text-ink-faint">{{ '@'.$order->seller->username }}</p>
                        </div>
                    </div>
                </div>

                @if ($currentUser->isAdmin() && $order->allowedNextStatuses() !== [])
                    <div class="card-pad">
                        <h2 class="font-display text-2xl leading-none text-ink">Update status</h2>
                        <form method="POST" action="{{ route('orders.update-status', $order) }}" class="mt-5 space-y-4">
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
