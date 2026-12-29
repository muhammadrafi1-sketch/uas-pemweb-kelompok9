<x-guest-layout title="Reset Password">
    <div>
        <h1 class="text-[26px] font-semibold tracking-tightest text-ink sm:text-[28px]">Buat password baru</h1>
        <p class="mt-2 text-sm leading-6 text-ink-soft">Masukkan email dan password baru untuk akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Password baru" />
            <x-text-input id="password" class="mt-1" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi password baru" />
            <x-text-input id="password_confirmation" class="mt-1" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full">Simpan Password Baru</button>

        <p class="pt-1 text-center text-sm text-ink-soft">
            <a href="{{ route('login') }}" class="link">Kembali ke halaman masuk</a>
        </p>
    </form>
</x-guest-layout>
