<x-app-layout title="Dashboard">
    @php($currentUser = auth()->user())

    <div class="container-page py-8 sm:py-10">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div class="flex items-center gap-4">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-full bg-accent-soft text-lg font-bold text-accent">
                    @if ($currentUser->photo_path)
                        <img src="{{ Storage::url($currentUser->photo_path) }}" alt="{{ $currentUser->name }}" class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                    @endif
                </span>
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Halo, {{ $currentUser->name }}</h1>
                    <p class="mt-1 text-sm text-ink-soft">
                        Anda masuk sebagai <span class="font-semibold text-ink">{{ $currentUser->roleLabel() }}</span>.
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
                @if ($currentUser->isModerator())
                    <a href="{{ route('reviews.index') }}" class="btn-primary">Moderasi Ulasan</a>
                @endif
                @if ($currentUser->isSuperadmin())
                    <a href="{{ route('users.index') }}" class="btn-secondary">Kelola Pengguna</a>
                @endif
            </div>
        </div>

        <dl class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stats as $label => $value)
                <div class="card p-5">
                    <dt class="text-xs font-medium text-ink-faint">{{ $label }}</dt>
                    <dd class="mt-2 text-xl font-extrabold tracking-tight text-ink sm:text-2xl">
                        @if (in_array($label, ['Pendapatan', 'Total Belanja'], true))
                            Rp {{ number_format((float) $value, 0, ',', '.') }}
                        @else
                            {{ number_format((float) $value, 0, ',', '.') }}
                        @endif
                    </dd>
                </div>
            @endforeach
        </dl>

        <div class="mt-8 grid items-start gap-6 lg:grid-cols-3">
            <section class="lg:col-span-2">
                <div class="mb-4 flex items-baseline justify-between gap-4">
                    <h2 class="text-lg font-bold text-ink">Pesanan Terbaru</h2>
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
                                        <tr class="transition hover:bg-surface-alt/60">
                                            <td class="td">
                                                <p class="font-semibold text-ink">{{ $order->product->name }}</p>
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
                    <h2 class="text-lg font-bold text-ink">Ulasan Terbaru</h2>
                    @if ($currentUser->canModerateReviews())
                        <a href="{{ route('reviews.index') }}" class="link-quiet text-[13px]">Kelola &rarr;</a>
                    @endif
                </div>

                <div class="card divide-y divide-line overflow-hidden">
                    @forelse ($latestReviews as $review)
                        <div class="p-4 sm:p-5">
                            <div class="flex items-center justify-between gap-3">
                                <p class="truncate text-sm font-semibold text-ink">{{ $review->reviewer->name }}</p>
                                <span class="shrink-0 text-xs font-medium text-gold" aria-label="Rating {{ $review->rating }} dari 5">{{ $review->rating }}/5 ★</span>
                            </div>
                            <p class="mt-0.5 text-xs text-ink-faint">{{ $review->product->name }}</p>
                            <p class="mt-2 line-clamp-2 text-sm leading-6 text-ink-soft">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center text-sm text-ink-faint">Belum ada ulasan.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
