<x-app-layout title="Katalog iPhone Bekas">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Katalog</p>
                <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">iPhone bekas tersedia</h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Cari berdasarkan model, warna, atau kapasitas penyimpanan.</p>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $products->total() }} produk ditemukan</p>
        </div>

        <form method="GET" action="{{ route('products.index') }}" class="mt-6 grid gap-3 rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900 md:grid-cols-4">
            <div class="md:col-span-2">
                <label for="q" class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Kata kunci</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="iPhone 13, Midnight..." class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            </div>
            <div>
                <label for="category" class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Kategori</label>
                <select id="category" name="category" class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="condition" class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Kondisi</label>
                <select id="condition" name="condition" class="w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                    <option value="">Semua kondisi</option>
                    @foreach (\App\Models\Product::CONDITIONS as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['condition'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2 md:col-span-4">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Terapkan Filter</button>
                <a href="{{ route('products.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Reset</a>
            </div>
        </form>

        @if ($products->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-gray-300 p-12 text-center dark:border-gray-700">
                <p class="font-semibold text-gray-900 dark:text-white">Produk tidak ditemukan</p>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Coba ubah kata kunci atau filter yang digunakan.</p>
                <a href="{{ route('products.index') }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Lihat semua produk</a>
            </div>
        @else
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
