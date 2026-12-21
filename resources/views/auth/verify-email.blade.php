<x-guest-layout title="Verifikasi Email">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Verifikasi email Anda</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Terima kasih sudah mendaftar! Sebelum mulai, verifikasi email Anda melalui tautan yang baru saja kami kirimkan. Jika tidak menerimanya, kami siap mengirim ulang.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/60 dark:text-emerald-300">
            Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.
        </div>
    @endif

    <div class="mt-6 space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Kirim Ulang Email Verifikasi</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Keluar</button>
        </form>
    </div>
</x-guest-layout>
