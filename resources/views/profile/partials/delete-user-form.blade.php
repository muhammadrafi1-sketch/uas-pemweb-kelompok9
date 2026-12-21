<section x-data="{ open: @js($errors->userDeletion->isNotEmpty()) }" class="space-y-4">
    <header>
        <h2 class="text-lg font-semibold text-rose-700 dark:text-rose-400">Hapus akun</h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Setelah akun dihapus, seluruh data dan sumber daya terkait akan dihapus permanen. Akun yang masih memiliki riwayat transaksi tidak dapat dihapus.
        </p>
    </header>

    <button type="button" @click="open = true" class="rounded-lg border border-rose-300 px-4 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-50 dark:border-rose-900 dark:text-rose-400 dark:hover:bg-rose-950/40">
        Hapus Akun
    </button>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 p-4">
        <div @click.outside="open = false" @keydown.escape.window="open = false" class="w-full max-w-md rounded-2xl bg-white p-6 text-left shadow-xl dark:bg-gray-900">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Yakin ingin menghapus akun?</h2>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Masukkan password Anda untuk mengonfirmasi. Tindakan ini tidak dapat dibatalkan.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}" class="mt-5 space-y-4">
                @csrf
                @method('delete')

                <div>
                    <x-input-label for="delete_password" value="Password" />
                    <x-text-input id="delete_password" name="password" type="password" class="mt-1 block w-full" placeholder="Masukkan password Anda" autocomplete="current-password" />
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="open = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-200">Batal</button>
                    <button type="submit" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">Ya, hapus akun</button>
                </div>
            </form>
        </div>
    </div>
</section>
