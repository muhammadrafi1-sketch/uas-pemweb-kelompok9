<x-app-layout title="Moderasi Ulasan">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Admin</p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">Moderasi ulasan</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Sembunyikan atau hapus ulasan yang tidak sesuai.</p>
        </div>

        <form method="GET" action="{{ route('reviews.index') }}" class="mt-6 flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900 sm:flex-row">
            <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari produk, pembeli, atau komentar..." class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            <select name="visibility" class="rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                <option value="">Semua visibilitas</option>
                <option value="visible" @selected(($filters['visibility'] ?? '') === 'visible')>Tampil</option>
                <option value="hidden" @selected(($filters['visibility'] ?? '') === 'hidden')>Disembunyikan</option>
            </select>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Filter</button>
            <a href="{{ route('reviews.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Reset</a>
        </form>

        <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-800/60 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Pembeli</th>
                            <th class="px-4 py-3">Rating</th>
                            <th class="px-4 py-3">Komentar</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($reviews as $review)
                            <tr x-data="{ deleteOpen: false }">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $review->product->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $review->order->order_number }}</p>
                                </td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $review->reviewer->name }}</td>
                                <td class="px-4 py-3 text-amber-500">{{ $review->rating }}/5 ★</td>
                                <td class="max-w-xs px-4 py-3 text-gray-600 dark:text-gray-300">
                                    <p class="line-clamp-2">{{ $review->comment }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $review->is_visible ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                                        {{ $review->is_visible ? 'Tampil' : 'Disembunyikan' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('reviews.toggle-visibility', $review) }}" class="inline">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">{{ $review->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                    </form>
                                    <button type="button" @click="deleteOpen = true" class="ml-3 text-sm font-medium text-rose-600 hover:text-rose-700 dark:text-rose-400">Hapus</button>

                                    <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 p-4">
                                        <div @click.outside="deleteOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 text-left shadow-xl dark:bg-gray-900">
                                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Hapus ulasan?</h2>
                                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Ulasan dari {{ $review->reviewer->name }} akan dihapus permanen.</p>
                                            <div class="mt-6 flex justify-end gap-3">
                                                <button type="button" @click="deleteOpen = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-200">Batal</button>
                                                <form method="POST" action="{{ route('reviews.destroy', $review) }}">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-10 text-center text-gray-500 dark:text-gray-400">Belum ada ulasan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">{{ $reviews->links() }}</div>
    </div>
</x-app-layout>
