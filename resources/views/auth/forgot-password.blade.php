<x-guest-layout title="Lupa Password">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Lupa password?</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Masukkan email akun Anda. Kami akan mengirimkan tautan untuk membuat password baru.</p>
    </div>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Kirim Tautan Reset</button>

        <p class="text-center text-sm text-gray-600 dark:text-gray-400">
            Ingat password Anda?
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Kembali ke halaman masuk</a>
        </p>
    </form>
</x-guest-layout>
