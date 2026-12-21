<section x-data="{ open: @js($errors->userDeletion->isNotEmpty()) }" class="space-y-5">
    <header>
        <h2 class="font-display text-[28px] leading-none text-danger">Hapus akun</h2>
        <p class="mt-2.5 max-w-xl text-sm leading-6 text-ink-soft">
            Setelah akun dihapus, seluruh data dan sumber daya terkait akan dihapus permanen. Akun yang masih memiliki riwayat transaksi tidak dapat dihapus.
        </p>
    </header>

    <button type="button" @click="open = true" class="btn-outline-danger">
        Hapus Akun
    </button>

    <div x-show="open" x-cloak class="dialog-overlay" @keydown.escape.window="open = false">
        <div @click.outside="open = false" class="dialog-panel">
            <h2 class="font-display text-2xl leading-none text-ink">Yakin ingin menghapus akun?</h2>
            <p class="mt-3 text-sm leading-6 text-ink-soft">
                Masukkan password Anda untuk mengonfirmasi. Tindakan ini tidak dapat dibatalkan.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}" class="mt-5 space-y-5">
                @csrf
                @method('delete')

                <div>
                    <x-input-label for="delete_password" value="Password" />
                    <x-text-input id="delete_password" name="password" type="password" class="mt-1" placeholder="Masukkan password Anda" autocomplete="current-password" />
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                </div>

                <div class="flex justify-end gap-3 border-t border-line pt-5">
                    <button type="button" @click="open = false" class="btn-secondary btn-sm">Batal</button>
                    <button type="submit" class="btn-danger btn-sm">Ya, hapus akun</button>
                </div>
            </form>
        </div>
    </div>
</section>
