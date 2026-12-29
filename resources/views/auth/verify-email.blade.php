<x-guest-layout title="Verifikasi Email">
    <div>
        <h1 class="text-[26px] font-semibold tracking-tightest text-ink sm:text-[28px]">Verifikasi email Anda</h1>
        <p class="mt-2 text-sm leading-6 text-ink-soft">
            Terima kasih sudah mendaftar. Sebelum mulai, verifikasi email Anda melalui tautan yang baru saja kami kirimkan. Jika tidak menerimanya, kami siap mengirim ulang.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 rounded-xl border border-success/25 bg-success-soft px-4 py-3 text-sm leading-6 text-success">
            Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.
        </div>
    @endif

    <div class="mt-6 space-y-3">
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
