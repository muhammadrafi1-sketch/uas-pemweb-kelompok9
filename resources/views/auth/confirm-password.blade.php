<x-guest-layout title="Konfirmasi Password">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Konfirmasi password</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Ini adalah area aman aplikasi. Masukkan password Anda sebelum melanjutkan.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" autofocus />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Konfirmasi</button>
    </form>
</x-guest-layout>
