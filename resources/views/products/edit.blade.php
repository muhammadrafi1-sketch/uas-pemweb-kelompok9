<x-app-layout :title="'Edit '.$product->name">
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Katalog</p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">Edit produk</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $product->name }} &middot; {{ $product->statusLabel() }}</p>
        </div>

        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="mt-6 space-y-6 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            @csrf
            @method('put')

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <x-input-label for="name" value="Nama produk" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $product->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="category_id" value="Kategori" />
                    <select id="category_id" name="category_id" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                @if ($sellers->isNotEmpty())
                    <div>
                        <x-input-label for="seller_id" value="Penjual (khusus admin)" />
                        <select id="seller_id" name="seller_id" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                            @foreach ($sellers as $seller)
                                <option value="{{ $seller->id }}" @selected((string) old('seller_id', $product->seller_id) === (string) $seller->id)>{{ $seller->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('seller_id')" class="mt-2" />
                    </div>
                @endif

                <div>
                    <x-input-label for="price" value="Harga (Rp)" />
                    <x-text-input id="price" name="price" type="number" min="100000" step="1000" class="mt-1 block w-full" :value="old('price', (int) $product->price)" required />
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="condition_grade" value="Kondisi" />
                    <select id="condition_grade" name="condition_grade" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" required>
                        @foreach (\App\Models\Product::CONDITIONS as $value => $label)
                            <option value="{{ $value }}" @selected(old('condition_grade', $product->condition_grade) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('condition_grade')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="storage" value="Penyimpanan" />
                    <x-text-input id="storage" name="storage" type="text" class="mt-1 block w-full" :value="old('storage', $product->storage)" required />
                    <x-input-error :messages="$errors->get('storage')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="color" value="Warna" />
                    <x-text-input id="color" name="color" type="text" class="mt-1 block w-full" :value="old('color', $product->color)" required />
                    <x-input-error :messages="$errors->get('color')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="battery_health" value="Battery health (%)" />
                    <x-text-input id="battery_health" name="battery_health" type="number" min="1" max="100" class="mt-1 block w-full" :value="old('battery_health', $product->battery_health)" required />
                    <x-input-error :messages="$errors->get('battery_health')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="status" value="Status" />
                    @if (in_array($product->status, [\App\Models\Product::STATUS_AVAILABLE, \App\Models\Product::STATUS_ARCHIVED], true))
                        <select id="status" name="status" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" required>
                            <option value="available" @selected(old('status', $product->status) === 'available')>Tersedia</option>
                            <option value="archived" @selected(old('status', $product->status) === 'archived')>Diarsipkan</option>
                        </select>
                    @else
                        <input type="hidden" name="status" value="{{ $product->status }}">
                        <div class="mt-1 rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">
                            Status {{ $product->statusLabel() }} dikunci karena sudah terhubung dengan pesanan.
                        </div>
                    @endif
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>

                <div class="sm:col-span-2">
                    <x-input-label for="description" value="Deskripsi" />
                    <textarea id="description" name="description" rows="5" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" required>{{ old('description', $product->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="sm:col-span-2">
                    <x-input-label for="image" value="Foto produk" />
                    @if ($product->image_path)
                        <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="mt-2 h-32 w-32 rounded-xl object-cover">
                    @endif
                    <input id="image" type="file" name="image" accept="image/*" class="mt-2 block w-full rounded-lg border border-gray-300 bg-white text-sm text-gray-700 file:mr-3 file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:file:bg-gray-700">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Biarkan kosong jika tidak ingin mengganti foto.</p>
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Perbarui Produk</button>
                <a href="{{ route('products.manage') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Batal</a>
                <a href="{{ route('products.show', $product) }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Lihat Halaman Produk</a>
            </div>
        </form>
    </div>
</x-app-layout>
