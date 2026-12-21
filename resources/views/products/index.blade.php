<x-app-layout title="Katalog iPhone Bekas">
    <div class="container-page py-10 sm:py-14">
        <div class="flex flex-col justify-between gap-6 border-b border-line pb-8 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Katalog</p>
                <h1 class="page-title mt-4">Unit yang tersedia.</h1>
                <p class="mt-4 max-w-lg text-[15px] leading-7 text-ink-soft">
                    Cari berdasarkan model, warna, atau kapasitas penyimpanan.
                </p>
            </div>
            <p class="shrink-0 text-sm text-ink-faint">
                <span class="font-semibold text-ink">{{ $products->total() }}</span> produk ditemukan
            </p>
        </div>

        <form method="GET" action="{{ route('products.index') }}" class="mt-8 grid gap-4 md:grid-cols-12 md:items-end">
            <div class="md:col-span-3">
                <label for="q" class="field-label">Kata kunci</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="iPhone 13, Midnight..." class="input input-sm">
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
            <div class="md:col-span-3">
                <label for="condition" class="field-label">Kondisi</label>
                <select id="condition" name="condition" class="input input-sm">
                    <option value="">Semua kondisi</option>
                    @foreach (\App\Models\Product::CONDITIONS as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['condition'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2 md:col-span-3 md:justify-end">
                <button type="submit" class="btn-primary btn-sm">Terapkan Filter</button>
                <a href="{{ route('products.index') }}" class="btn-quiet btn-sm">Reset</a>
            </div>
        </form>

        @if ($products->isEmpty())
            <div class="empty-state mt-10">
                <p class="font-display text-3xl text-ink">Produk tidak ditemukan.</p>
                <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-ink-soft">
                    Coba ubah kata kunci atau filter yang digunakan, atau lihat seluruh unit yang tersedia.
                </p>
                <a href="{{ route('products.index') }}" class="btn-primary mt-6">Lihat semua produk</a>
            </div>
        @else
            <div class="mt-10 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-14">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
