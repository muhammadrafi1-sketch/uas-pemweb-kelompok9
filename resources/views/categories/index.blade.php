<x-app-layout title="Kelola Kategori">
    <div class="container-page py-10 sm:py-14">
        <div class="flex flex-col justify-between gap-5 border-b border-line pb-8 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Admin</p>
                <h1 class="page-title mt-4">Kategori produk.</h1>
                <p class="mt-4 max-w-lg text-[15px] leading-7 text-ink-soft">Kelola pengelompokan produk iPhone bekas.</p>
            </div>
            <a href="{{ route('categories.create') }}" class="btn-primary w-fit">Tambah Kategori</a>
        </div>

        <form method="GET" action="{{ route('categories.index') }}" class="mt-8 flex flex-col gap-3 sm:flex-row">
            <label for="q" class="sr-only">Cari nama kategori</label>
            <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama kategori..." class="input input-sm sm:max-w-xs">
            <label for="status" class="sr-only">Status</label>
            <select id="status" name="status" class="input input-sm sm:w-44">
                <option value="">Semua status</option>
                <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Nonaktif</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary btn-sm">Filter</button>
                <a href="{{ route('categories.index') }}" class="btn-quiet btn-sm">Reset</a>
            </div>
        </form>

        <div class="table-shell mt-8">
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead class="table-head">
                        <tr>
                            <th class="th">Nama</th>
                            <th class="th">Slug</th>
                            <th class="th">Produk</th>
                            <th class="th">Status</th>
                            <th class="th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($categories as $category)
                            <tr x-data="{ deleteOpen: false }" class="transition hover:bg-surface-alt/40">
                                <td class="td">
                                    <p class="font-medium text-ink">{{ $category->name }}</p>
                                    <p class="mt-1 line-clamp-1 text-xs text-ink-faint">{{ $category->description ?: '-' }}</p>
                                </td>
                                <td class="td text-[13px] text-ink-soft">{{ $category->slug }}</td>
                                <td class="td tabular-nums text-ink-soft">{{ $category->products_count }}</td>
                                <td class="td">
                                    <span class="badge {{ $category->is_active ? 'badge-success' : 'badge-neutral' }}">
                                        {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="td whitespace-nowrap text-right">
                                    <a href="{{ route('categories.edit', $category) }}" class="link text-[13px]">Edit</a>
                                    <button type="button" @click="deleteOpen = true" class="ml-3.5 text-[13px] font-medium text-danger underline-offset-4 transition hover:underline">Hapus</button>

                                    <div x-show="deleteOpen" x-cloak class="dialog-overlay" @keydown.escape.window="deleteOpen = false">
                                        <div @click.outside="deleteOpen = false" class="dialog-panel">
                                            <h2 class="font-display text-2xl leading-none text-ink">Hapus kategori?</h2>
                                            <p class="mt-3 text-sm leading-6 text-ink-soft">Kategori "{{ $category->name }}" akan dihapus jika belum memiliki produk.</p>
                                            <div class="mt-6 flex justify-end gap-3">
                                                <button type="button" @click="deleteOpen = false" class="btn-secondary btn-sm">Batal</button>
                                                <form method="POST" action="{{ route('categories.destroy', $category) }}">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-ink-faint">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-10">{{ $categories->links() }}</div>
    </div>
</x-app-layout>
