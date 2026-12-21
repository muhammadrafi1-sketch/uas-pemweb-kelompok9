<x-guest-layout title="Verifikasi Email">
    <div>
        <p class="eyebrow">Verifikasi</p>
        <h1 class="mt-4 font-display text-[40px] leading-none tracking-[-0.015em] text-ink">Verifikasi email Anda.</h1>
        <p class="mt-3 text-sm leading-6 text-ink-soft">
            Terima kasih sudah mendaftar. Sebelum mulai, verifikasi email Anda melalui tautan yang baru saja kami kirimkan. Jika tidak menerimanya, kami siap mengirim ulang.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-5 rounded-md border border-accent/25 bg-accent-soft px-3.5 py-2.5 text-[13px] leading-6 text-accent">
            Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.
        </div>
    @endif

    <div class="mt-7 space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary w-full">Kirim Ulang Email Verifikasi</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-secondary w-full">Keluar</button>
        </form>
    </div>
</x-guest-layout>
