<x-app-layout title="Kelola Produk">
    <div class="container-page py-8 sm:py-10">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <h1 class="page-title">Kelola Produk</h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-ink-soft">Semua produk yang dijual di toko.</p>
            </div>
            <a href="{{ route('products.create') }}" class="btn-primary w-fit">Tambah Produk</a>
        </div>

        <form method="GET" action="{{ route('products.manage') }}" class="card mt-6 grid gap-4 p-4 sm:p-5 md:grid-cols-12 md:items-end">
            <div class="md:col-span-4">
                <label for="q" class="field-label">Cari produk</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama produk..." class="input input-sm">
            </div>
            <div class="md:col-span-3">
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="input input-sm">
                    <option value="">Semua status</option>
                    <option value="available" @selected(($filters['status'] ?? '') === 'available')>Tersedia</option>
                    <option value="reserved" @selected(($filters['status'] ?? '') === 'reserved')>Dipesan</option>
                    <option value="sold" @selected(($filters['status'] ?? '') === 'sold')>Terjual</option>
                    <option value="archived" @selected(($filters['status'] ?? '') === 'archived')>Diarsipkan</option>
                </select>
            </div>
            <div class="md:col-span-3">
                <label for="category" class="field-label">Kategori</label>
                <select id="category" name="category" class="input input-sm">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2 md:col-span-2 md:justify-end">
                <button type="submit" class="btn-primary btn-sm">Filter</button>
                <a href="{{ route('products.manage') }}" class="btn-quiet btn-sm">Reset</a>
            </div>
        </form>

        <div class="table-shell mt-6">
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead class="table-head">
                        <tr>
                            <th class="th">Produk</th>
                            <th class="th">Kategori</th>
                            <th class="th">Dikelola oleh</th>
                            <th class="th">Harga</th>
                            <th class="th">Status</th>
                            <th class="th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($products as $product)
                            <tr x-data="{ deleteOpen: false }" class="transition hover:bg-surface-alt/60">
                                <td class="td">
                                    <div class="flex items-center gap-3">
                                        <x-product-visual :product="$product" compact class="h-12 w-12 shrink-0 overflow-hidden rounded-lg border border-line bg-surface-alt" />
                                        <div class="min-w-0">
                                            <p class="whitespace-nowrap font-semibold text-ink">{{ $product->name }}</p>
                                            <p class="mt-0.5 text-xs text-ink-faint">{{ $product->conditionLabel() }} &middot; {{ $product->color }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="td text-ink-soft">{{ $product->category->name }}</td>
                                <td class="td text-ink-soft">{{ $product->seller->name }}</td>
                                <td class="td whitespace-nowrap text-ink-soft">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                                <td class="td">
                                    @php($statusClasses = match ($product->status) {
                                        'available' => 'badge-success',
                                        'reserved' => 'badge-warn',
                                        'archived' => 'badge-danger',
                                        default => 'badge-neutral',
                                    })
                                    <span class="badge {{ $statusClasses }}">{{ $product->statusLabel() }}</span>
                                </td>
                                <td class="td whitespace-nowrap text-right">
                                    <a href="{{ route('products.show', $product) }}" class="text-[13px] font-medium text-ink-soft transition hover:text-ink">Lihat</a>
                                    <a href="{{ route('products.edit', $product) }}" class="link ml-3.5 text-[13px]">Edit</a>
                                    @can('delete-products')
                                        <button type="button" @click="deleteOpen = true" class="ml-3.5 text-[13px] font-semibold text-danger hover:underline">Hapus</button>

                                        <div x-show="deleteOpen" x-cloak class="dialog-overlay" @keydown.escape.window="deleteOpen = false">
                                            <div @click.outside="deleteOpen = false" class="dialog-panel">
                                                <h2 class="text-lg font-bold text-ink">Hapus produk?</h2>
                                                <p class="mt-2 text-sm leading-6 text-ink-soft">Produk "{{ $product->name }}" akan dihapus permanen jika belum memiliki pesanan.</p>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <button type="button" @click="deleteOpen = false" class="btn-secondary btn-sm">Batal</button>
                                                    <form method="POST" action="{{ route('products.destroy', $product) }}">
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
                            <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-ink-faint">Belum ada produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8">{{ $products->links() }}</div>
    </div>
</x-app-layout>
