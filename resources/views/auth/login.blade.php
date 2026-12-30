<x-guest-layout title="Masuk">
    <div>
        <p class="eyebrow">Masuk akun</p>
        <h1 class="mt-2 text-[28px] font-semibold leading-tight tracking-tightest text-ink sm:text-[32px]">Selamat datang kembali</h1>
        <p class="mt-2 text-sm leading-6 text-ink-soft">Gunakan email atau username akun Anda untuk melanjutkan.</p>
    </div>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4" x-data="{ showPassword: false }">
        @csrf

        <div>
            <x-input-label for="login" value="Email atau username" />
            <x-text-input id="login" class="mt-1.5" type="text" name="login" :value="old('login')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between gap-3">
                <x-input-label for="password" value="Password" />
                @if (Route::has('password.request'))
                    <a class="mb-1.5 text-[12.5px] font-medium text-accent hover:underline" href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>
            <div class="relative">
                <x-text-input id="password" class="pr-11" type="password" x-bind:type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password" />
                <button type="button" @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-lg text-ink-faint transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-ink/20"
                    :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'" :aria-pressed="showPassword">
                    <svg x-show="!showPassword" x-cloak class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12s-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z" />
                        <circle cx="12" cy="12" r="2.75" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 6.1A9.7 9.7 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a17 17 0 0 1-3.2 4M6.4 7.6A17.4 17.4 0 0 0 2.5 12s3.5 6.5 9.5 6.5c1.5 0 2.9-.4 4.1-1M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex cursor-pointer items-center">
                <input id="remember_me" type="checkbox" class="rounded border-line-strong text-accent focus:ring-accent" name="remember">
                <span class="ms-2 text-[13px] text-ink-soft">Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="btn-primary w-full py-3">Masuk</button>

        <p class="pt-1 text-center text-sm text-ink-soft">
            Belum punya akun?
            <a href="{{ route('register') }}" class="link">Daftar sekarang</a>
        </p>
    </form>
</x-guest-layout>
