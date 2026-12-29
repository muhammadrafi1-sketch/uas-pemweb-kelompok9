<x-app-layout title="Tambah Produk">
    <div class="container-page py-8 sm:py-10">
        <div class="mx-auto max-w-3xl">
            <div>
                <h1 class="page-title">Tambah Produk</h1>
                <p class="mt-2 text-sm leading-6 text-ink-soft">Lengkapi detail unit iPhone bekas yang akan dijual.</p>
            </div>

            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="card-pad mt-6 space-y-6 sm:p-7">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <x-input-label for="name" value="Nama produk" />
                        <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name')" placeholder="Contoh: iPhone 13 128GB" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category_id" value="Kategori" />
                        <select id="category_id" name="category_id" class="input mt-1" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="price" value="Harga (Rp)" />
                        <x-text-input id="price" name="price" type="number" min="100000" step="1000" class="mt-1" :value="old('price')" required />
                        <x-input-error :messages="$errors->get('price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="condition_grade" value="Kondisi" />
                        <select id="condition_grade" name="condition_grade" class="input mt-1" required>
                            @foreach (\App\Models\Product::CONDITIONS as $value => $label)
                                <option value="{{ $value }}" @selected(old('condition_grade') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('condition_grade')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="storage" value="Penyimpanan" />
                        <x-text-input id="storage" name="storage" type="text" class="mt-1" :value="old('storage')" placeholder="128GB" required />
                        <x-input-error :messages="$errors->get('storage')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="color" value="Warna" />
                        <x-text-input id="color" name="color" type="text" class="mt-1" :value="old('color')" placeholder="Midnight" required />
                        <x-input-error :messages="$errors->get('color')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="battery_health" value="Battery health (%)" />
                        <x-text-input id="battery_health" name="battery_health" type="number" min="1" max="100" class="mt-1" :value="old('battery_health')" required />
                        <x-input-error :messages="$errors->get('battery_health')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="status" value="Status" />
                        <select id="status" name="status" class="input mt-1" required>
                            <option value="available" @selected(old('status', 'available') === 'available')>Tersedia</option>
                            <option value="archived" @selected(old('status') === 'archived')>Diarsipkan</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div class="sm:col-span-2">
                        <x-input-label for="description" value="Deskripsi" />
                        <textarea id="description" name="description" rows="5" class="input mt-1" required>{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="sm:col-span-2">
                        <x-input-label for="image" value="Foto produk" />
                        <input id="image" type="file" name="image" accept="image/*" class="file-input mt-1">
                        <p class="mt-2 text-xs text-ink-faint">JPG, PNG, atau WEBP maksimal 2 MB.</p>
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 border-t border-line pt-6">
                    <button type="submit" class="btn-primary">Simpan Produk</button>
                    <a href="{{ route('products.manage') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
