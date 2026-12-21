<x-guest-layout title="Masuk">
    <div>
        <p class="eyebrow">Akun</p>
        <h1 class="mt-4 font-display text-[40px] leading-none tracking-[-0.015em] text-ink">Selamat datang kembali.</h1>
        <p class="mt-3 text-sm leading-6 text-ink-soft">Gunakan email atau username akun Anda untuk masuk.</p>
    </div>

    <x-auth-session-status class="mt-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">
        @csrf

        <div>
            <x-input-label for="login" value="Email atau username" />
            <x-text-input id="login" class="mt-1" type="text" name="login" :value="old('login')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-1" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-line-strong bg-surface text-accent focus:ring-accent" name="remember">
                <span class="ms-2 text-[13px] text-ink-soft">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-[13px] text-ink-soft underline-offset-4 transition hover:text-ink hover:underline" href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn-primary w-full">Masuk</button>

        <p class="pt-1 text-center text-sm text-ink-soft">
            Belum punya akun?
            <a href="{{ route('register') }}" class="link">Daftar sekarang</a>
        </p>
    </form>

    <div class="mt-8 border-t border-line pt-5">
        <p class="eyebrow-plain">Akun demo</p>
        <dl class="mt-3.5 grid gap-2 text-[13px] text-ink-soft">
            <div class="flex items-center justify-between gap-3">
                <dt>Superadmin</dt>
                <dd class="font-mono text-xs text-ink">{{ 'superadmin' }} <span class="text-ink-faint">/</span> {{ 'password' }}</dd>
            </div>
            <div class="flex items-center justify-between gap-3">
                <dt>Admin</dt>
                <dd class="font-mono text-xs text-ink">{{ 'admin' }} <span class="text-ink-faint">/</span> {{ 'password' }}</dd>
            </div>
            <div class="flex items-center justify-between gap-3">
                <dt>Pembeli</dt>
                <dd class="font-mono text-xs text-ink">{{ 'buyer' }} <span class="text-ink-faint">/</span> {{ 'password' }}</dd>
            </div>
        </dl>
    </div>
</x-guest-layout>
