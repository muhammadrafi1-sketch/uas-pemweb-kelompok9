<section class="space-y-6">
    <header>
        <h2 class="text-lg font-semibold text-rose-700 dark:text-rose-400">Hapus akun</h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Setelah akun dihapus, seluruh data dan sumber daya terkait akan dihapus permanen. Akun yang masih memiliki riwayat transaksi tidak dapat dihapus.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Hapus Akun</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Yakin ingin menghapus akun?</h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Masukkan password Anda untuk mengonfirmasi. Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Password" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Masukkan password Anda"
                    autocomplete="current-password"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>

                <x-danger-button class="ms-3">Ya, hapus akun</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
