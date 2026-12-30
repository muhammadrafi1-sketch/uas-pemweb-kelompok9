<x-app-layout title="Moderasi Ulasan">
    <div class="container-page py-8 sm:py-10">
        <div>
            <h1 class="page-title">Moderasi Ulasan</h1>
            <p class="mt-2 max-w-xl text-sm leading-6 text-ink-soft">Sembunyikan ulasan yang tidak sesuai. Penghapusan permanen hanya dapat dilakukan superadmin.</p>
        </div>

        <form method="GET" action="{{ route('reviews.index') }}" class="card mt-6 flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
            <label for="q" class="sr-only">Cari ulasan</label>
            <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari produk, pembeli, atau komentar..." class="input input-sm sm:max-w-sm">
            <label for="visibility" class="sr-only">Visibilitas</label>
            <select id="visibility" name="visibility" class="input input-sm sm:w-48">
                <option value="">Semua visibilitas</option>
                <option value="visible" @selected(($filters['visibility'] ?? '') === 'visible')>Tampil</option>
                <option value="hidden" @selected(($filters['visibility'] ?? '') === 'hidden')>Disembunyikan</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary btn-sm">Filter</button>
                <a href="{{ route('reviews.index') }}" class="btn-quiet btn-sm">Reset</a>
            </div>
        </form>

        <div class="table-shell mt-6">
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead class="table-head">
                        <tr>
                            <th class="th">Produk</th>
                            <th class="th">Pembeli</th>
                            <th class="th">Rating</th>
                            <th class="th">Komentar</th>
                            <th class="th">Status</th>
                            <th class="th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($reviews as $review)
                            <tr x-data="{ deleteOpen: false }" class="transition hover:bg-surface-alt/60">
                                <td class="td">
                                    <p class="font-semibold text-ink">{{ $review->product->name }}</p>
                                    <p class="mt-0.5 text-xs text-ink-faint">{{ $review->order->order_number }}</p>
                                </td>
                                <td class="td text-ink-soft">{{ $review->reviewer->name }}</td>
                                <td class="td whitespace-nowrap text-[13px] font-medium text-gold">{{ $review->rating }}/5 ★</td>
                                <td class="td max-w-xs text-ink-soft">
                                    <p class="line-clamp-2 text-[13.5px] leading-6">{{ $review->comment }}</p>
                                </td>
                                <td class="td">
                                    <span class="badge {{ $review->is_visible ? 'badge-success' : 'badge-neutral' }}">
                                        {{ $review->is_visible ? 'Tampil' : 'Disembunyikan' }}
                                    </span>
                                </td>
                                <td class="td whitespace-nowrap text-right">
                                    <form method="POST" action="{{ route('reviews.toggle-visibility', $review) }}" class="inline">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="link text-[13px]">{{ $review->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                    </form>
                                    @can('delete-reviews')
                                        <button type="button" @click="deleteOpen = true" class="ml-3.5 text-[13px] font-semibold text-danger hover:underline">Hapus</button>

                                        <div x-show="deleteOpen" x-cloak class="dialog-overlay" @keydown.escape.window="deleteOpen = false">
                                            <div @click.outside="deleteOpen = false" class="dialog-panel">
                                                <h2 class="text-lg font-bold text-ink">Hapus ulasan?</h2>
                                                <p class="mt-2 text-sm leading-6 text-ink-soft">Ulasan dari {{ $review->reviewer->name }} akan dihapus permanen.</p>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <button type="button" @click="deleteOpen = false" class="btn-secondary btn-sm">Batal</button>
                                                    <form method="POST" action="{{ route('reviews.destroy', $review) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-ink-faint">Belum ada ulasan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8">{{ $reviews->links() }}</div>
    </div>
</x-app-layout>
