<x-app-layout title="Kelola Produk">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Katalog</p>
                <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">Kelola produk</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ auth()->user()->isSeller() ? 'Produk milik toko Anda.' : 'Semua produk pada marketplace.' }}
                </p>
            </div>
            <a href="{{ route('products.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Tambah Produk</a>
        </div>

        <form method="GET" action="{{ route('products.manage') }}" class="mt-6 grid gap-3 rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900 md:grid-cols-4">
            <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama produk..." class="rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            <select name="status" class="rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                <option value="">Semua status</option>
                <option value="available" @selected(($filters['status'] ?? '') === 'available')>Tersedia</option>
                <option value="reserved" @selected(($filters['status'] ?? '') === 'reserved')>Dipesan</option>
                <option value="sold" @selected(($filters['status'] ?? '') === 'sold')>Terjual</option>
                <option value="archived" @selected(($filters['status'] ?? '') === 'archived')>Diarsipkan</option>
            </select>
            <select name="category" class="rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Filter</button>
                <a href="{{ route('products.manage') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Reset</a>
            </div>
        </form>

        <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-800/60 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Penjual</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($products as $product)
                            <tr x-data="{ deleteOpen: false }">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-gray-100 text-[10px] font-bold text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                                            @if ($product->image_path)
                                                <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                            @else
                                                {{ $product->storage }}
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white">{{ $product->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $product->conditionLabel() }} &middot; {{ $product->color }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $product->category->name }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $product->seller->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-600 dark:text-gray-300">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    @php($statusClasses = match ($product->status) {
                                        'available' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                                        'reserved' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                                        'archived' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
                                        default => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                    })
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $statusClasses }}">{{ $product->statusLabel() }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('products.show', $product) }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Lihat</a>
                                    <a href="{{ route('products.edit', $product) }}" class="ml-3 text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Edit</a>
                                    <button type="button" @click="deleteOpen = true" class="ml-3 text-sm font-medium text-rose-600 hover:text-rose-700 dark:text-rose-400">Hapus</button>

                                    <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 p-4">
                                        <div @click.outside="deleteOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 text-left shadow-xl dark:bg-gray-900">
                                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Hapus produk?</h2>
                                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Produk "{{ $product->name }}" akan dihapus permanen jika belum memiliki pesanan.</p>
                                            <div class="mt-6 flex justify-end gap-3">
                                                <button type="button" @click="deleteOpen = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-200">Batal</button>
                                                <form method="POST" action="{{ route('products.destroy', $product) }}">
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
                            <tr><td colspan="6" class="px-4 py-10 text-center text-gray-500 dark:text-gray-400">Belum ada produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">{{ $products->links() }}</div>
    </div>
</x-app-layout>
