<x-app-layout title="Dashboard">
    @php($currentUser = auth()->user())

    <div class="container-page py-10 sm:py-14">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div class="flex items-start gap-4">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-full border border-line bg-accent-soft text-base font-semibold text-accent">
                    @if ($currentUser->photo_path)
                        <img src="{{ Storage::url($currentUser->photo_path) }}" alt="{{ $currentUser->name }}" class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                    @endif
                </span>
                <div>
                    <p class="eyebrow-plain">Dashboard &middot; {{ $currentUser->roleLabel() }}</p>
                    <h1 class="mt-3 font-display text-4xl leading-none tracking-[-0.015em] text-ink sm:text-5xl">
                        Halo, {{ $currentUser->name }}.
                    </h1>
                    <p class="mt-3 text-sm text-ink-soft">
                        Anda masuk sebagai <span class="font-medium text-ink">{{ $currentUser->roleLabel() }}</span>.
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2.5">
                @if ($currentUser->isBuyer())
                    <a href="{{ route('products.index') }}" class="btn-primary">Cari Produk</a>
                @endif
                @if ($currentUser->canManageProducts())
                    <a href="{{ route('products.create') }}" class="btn-primary">Tambah Produk</a>
                @endif
                @if ($currentUser->isAdmin())
                    <a href="{{ route('payments.index') }}" class="btn-secondary">Verifikasi Pembayaran</a>
                @endif
            </div>
        </div>

        {{-- Ringkasan angka --}}
        <dl class="mt-10 grid gap-x-8 gap-y-6 border-y border-line py-7 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stats as $label => $value)
                <div>
                    <dt class="text-[10.5px] font-medium uppercase tracking-[0.16em] text-ink-faint">{{ $label }}</dt>
                    <dd class="mt-2.5 font-display text-[36px] leading-none text-ink">
                        @if (in_array($label, ['Pendapatan', 'Total Belanja'], true))
                            Rp {{ number_format((float) $value, 0, ',', '.') }}
                        @else
                            {{ number_format((float) $value, 0, ',', '.') }}
                        @endif
                    </dd>
                </div>
            @endforeach
        </dl>

        <div class="mt-10 grid gap-10 lg:grid-cols-3 lg:gap-8">
            <section class="lg:col-span-2">
                <div class="mb-4 flex items-baseline justify-between gap-4">
                    <h2 class="font-display text-2xl leading-none text-ink">Pesanan terbaru</h2>
                    <a href="{{ route('orders.index') }}" class="link-quiet text-[13px]">Lihat semua &rarr;</a>
                </div>

                <div class="table-shell">
                    @if ($latestOrders->isEmpty())
                        <div class="px-6 py-12 text-center text-sm text-ink-faint">Belum ada pesanan.</div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="table-base">
                                <thead class="table-head">
                                    <tr>
                                        <th class="th">Produk</th>
                                        <th class="th">Status</th>
                                        <th class="th">Total</th>
                                        <th class="th"><span class="sr-only">Aksi</span></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-line">
                                    @foreach ($latestOrders as $order)
                                        <tr class="transition hover:bg-surface-alt/40">
                                            <td class="td">
                                                <p class="font-medium text-ink">{{ $order->product->name }}</p>
                                                <p class="mt-0.5 text-xs text-ink-faint">{{ $order->order_number }}</p>
                                            </td>
                                            <td class="td"><span class="badge {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span></td>
                                            <td class="td whitespace-nowrap text-ink-soft">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                            <td class="td text-right"><a href="{{ route('orders.show', $order) }}" class="link text-[13px]">Detail</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </section>

            <section>
                <div class="mb-4 flex items-baseline justify-between gap-4">
                    <h2 class="font-display text-2xl leading-none text-ink">Ulasan terbaru</h2>
                    @if ($currentUser->isAdmin())
                        <a href="{{ route('reviews.index') }}" class="link-quiet text-[13px]">Kelola &rarr;</a>
                    @endif
                </div>

                <div class="card divide-y divide-line">
                    @forelse ($latestReviews as $review)
                        <div class="p-5">
                            <div class="flex items-center justify-between gap-3">
                                <p class="truncate text-sm font-semibold text-ink">{{ $review->reviewer->name }}</p>
                                <span class="shrink-0 text-xs text-gold" aria-label="Rating {{ $review->rating }} dari 5">{{ $review->rating }}/5 ★</span>
                            </div>
                            <p class="mt-0.5 text-xs text-ink-faint">{{ $review->product->name }}</p>
                            <p class="mt-2.5 line-clamp-2 text-[13.5px] leading-6 text-ink-soft">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center text-sm text-ink-faint">Belum ada ulasan.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
