<x-guest-layout title="Konfirmasi Password">
    <div>
        <h1 class="text-[26px] font-semibold tracking-tightest text-ink sm:text-[28px]">Konfirmasi password</h1>
        <p class="mt-2 text-sm leading-6 text-ink-soft">
            Masukkan password Anda sebelum melanjutkan ke area aman aplikasi.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-1" type="password" name="password" required autocomplete="current-password" autofocus />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full">Konfirmasi</button>
    </form>
</x-guest-layout>
