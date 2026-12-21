<x-app-layout :title="'Edit '.$category->name">
    <div class="container-page py-10 sm:py-14">
        <div class="mx-auto max-w-2xl">
            <div class="border-b border-line pb-8">
                <p class="eyebrow">Admin</p>
                <h1 class="page-title mt-4">Edit kategori.</h1>
                <p class="mt-4 text-[15px] leading-7 text-ink-soft">{{ $category->name }}</p>
            </div>

            <form method="POST" action="{{ route('categories.update', $category) }}" class="card-pad mt-8 space-y-5 sm:p-8">
                @csrf
                @method('put')

                <div>
                    <x-input-label for="name" value="Nama kategori" />
                    <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name', $category->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi" />
                    <textarea id="description" name="description" rows="3" class="input mt-1">{{ old('description', $category->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="icon" value="Ikon (opsional)" />
                    <x-text-input id="icon" name="icon" type="text" class="mt-1" :value="old('icon', $category->icon)" />
                    <x-input-error :messages="$errors->get('icon')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="is_active" value="Status" />
                    <select id="is_active" name="is_active" class="input mt-1">
                        <option value="1" @selected((string) old('is_active', (int) $category->is_active) === '1')>Aktif</option>
                        <option value="0" @selected((string) old('is_active', (int) $category->is_active) === '0')>Nonaktif</option>
                    </select>
                    <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
                </div>

                <div class="flex flex-wrap gap-3 border-t border-line pt-6">
                    <button type="submit" class="btn-primary">Perbarui</button>
                    <a href="{{ route('categories.index') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
