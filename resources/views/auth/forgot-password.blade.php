<x-guest-layout title="Lupa Password">
    <div>
        <p class="eyebrow">Bantuan akun</p>
        <h1 class="mt-4 font-display text-[40px] leading-none tracking-[-0.015em] text-ink">Lupa password?</h1>
        <p class="mt-3 text-sm leading-6 text-ink-soft">
            Masukkan email akun Anda. Kami akan mengirimkan tautan untuk membuat password baru.
        </p>
    </div>

    <x-auth-session-status class="mt-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full">Kirim Tautan Reset</button>

        <p class="pt-1 text-center text-sm text-ink-soft">
            Ingat password Anda?
            <a href="{{ route('login') }}" class="link">Kembali ke halaman masuk</a>
        </p>
    </form>
</x-guest-layout>
