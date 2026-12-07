<x-app-layout :title="'Edit '.$category->name">
    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6 lg:px-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Admin</p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">Edit kategori</h1>
        </div>

        <form method="POST" action="{{ route('categories.update', $category) }}" class="mt-6 space-y-4 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            @csrf
            @method('put')
            <div>
                <x-input-label for="name" value="Nama kategori" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $category->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="description" value="Deskripsi" />
                <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">{{ old('description', $category->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="icon" value="Ikon (opsional)" />
                <x-text-input id="icon" name="icon" type="text" class="mt-1 block w-full" :value="old('icon', $category->icon)" />
                <x-input-error :messages="$errors->get('icon')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="is_active" value="Status" />
                <select id="is_active" name="is_active" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                    <option value="1" @selected((string) old('is_active', (int) $category->is_active) === '1')>Aktif</option>
                    <option value="0" @selected((string) old('is_active', (int) $category->is_active) === '0')>Nonaktif</option>
                </select>
                <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
            </div>
            <div class="flex gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Perbarui</button>
                <a href="{{ route('categories.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
