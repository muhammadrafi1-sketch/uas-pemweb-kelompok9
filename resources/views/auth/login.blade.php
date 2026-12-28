<x-guest-layout title="Masuk">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Masuk ke iSecond</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Gunakan email atau username akun Anda.</p>
    </div>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="login" value="Email atau username" />
            <x-text-input id="login" class="mt-1 block w-full" type="text" name="login" :value="old('login')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-gray-600 underline hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100" href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Masuk</button>

        <p class="text-center text-sm text-gray-600 dark:text-gray-400">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Daftar sekarang</a>
        </p>
    </form>

    <div class="mt-6 rounded-xl border border-dashed border-gray-300 p-4 text-xs text-gray-600 dark:border-gray-700 dark:text-gray-400">
        <p class="font-semibold text-gray-900 dark:text-white">Akun demo</p>
        <div class="mt-2 grid gap-1">
            <p>Superadmin: <span class="font-mono">superadmin</span> / <span class="font-mono">password</span></p>
            <p>Admin: <span class="font-mono">admin</span> / <span class="font-mono">password</span></p>
            <p>Penjual: <span class="font-mono">seller</span> / <span class="font-mono">password</span></p>
            <p>Pembeli: <span class="font-mono">buyer</span> / <span class="font-mono">password</span></p>
        </div>
    </div>
</x-guest-layout>
