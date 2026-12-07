<x-app-layout title="Kelola Kategori">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Admin</p>
                <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">Kategori produk</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Kelola pengelompokan produk iPhone bekas.</p>
            </div>
            <a href="{{ route('categories.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Tambah Kategori</a>
        </div>

        <form method="GET" action="{{ route('categories.index') }}" class="mt-6 flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900 sm:flex-row">
            <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama kategori..." class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            <select name="status" class="rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                <option value="">Semua status</option>
                <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Nonaktif</option>
            </select>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Filter</button>
            <a href="{{ route('categories.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Reset</a>
        </form>

        <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-800/60 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Slug</th>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($categories as $category)
                            <tr x-data="{ deleteOpen: false }">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $category->name }}</p>
                                    <p class="mt-1 line-clamp-1 text-xs text-gray-500 dark:text-gray-400">{{ $category->description ?: '-' }}</p>
                                </td>
                                <td class="px-4 py-3 text-gray-500 dark:text-gray-400">{{ $category->slug }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $category->products_count }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $category->is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                                        {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('categories.edit', $category) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Edit</a>
                                    <button type="button" @click="deleteOpen = true" class="ml-3 text-sm font-medium text-rose-600 hover:text-rose-700 dark:text-rose-400">Hapus</button>

                                    <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 p-4">
                                        <div @click.outside="deleteOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 text-left shadow-xl dark:bg-gray-900">
                                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Hapus kategori?</h2>
                                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Kategori "{{ $category->name }}" akan dihapus jika belum memiliki produk.</p>
                                            <div class="mt-6 flex justify-end gap-3">
                                                <button type="button" @click="deleteOpen = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-200">Batal</button>
                                                <form method="POST" action="{{ route('categories.destroy', $category) }}">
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
                            <tr><td colspan="5" class="px-4 py-10 text-center text-gray-500 dark:text-gray-400">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">{{ $categories->links() }}</div>
    </div>
</x-app-layout>
