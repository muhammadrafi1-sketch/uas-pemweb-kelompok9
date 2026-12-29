<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php($pageTitle = $attributes->get('title'))
        <title>{{ $pageTitle ? $pageTitle.' | '.config('app.name') : config('app.name') }}</title>

        <script>
            if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-paper font-sans text-ink antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-2">
            <div class="flex min-h-screen flex-col">
                <div class="flex items-center justify-between px-5 py-5 sm:px-8">
                    <a href="{{ route('home') }}" class="flex items-baseline gap-2" aria-label="DigiCell - Beranda">
                        <span class="text-[16px] font-semibold tracking-tight text-ink">DigiCell</span>
                        <span class="text-[10.5px] font-medium uppercase tracking-[0.14em] text-ink-faint">iPhone Store</span>
                    </a>
                    <x-theme-toggle />
                </div>

                <main class="flex flex-1 items-center justify-center px-5 pb-12 pt-4 sm:px-8">
                    <div class="w-full max-w-[420px]">
                        @include('partials.flash')
                        {{ $slot }}
                    </div>
                </main>

                <p class="px-5 pb-6 text-center text-xs text-ink-faint sm:px-8">
                    &copy; {{ now()->year }} DigiCell &middot; Kelompok 9
                </p>
            </div>

            <aside class="relative hidden flex-col justify-between bg-ink p-12 text-paper lg:flex xl:p-16">
                <a href="{{ route('home') }}" class="flex items-baseline gap-2">
                    <span class="text-[17px] font-semibold tracking-tight">DigiCell</span>
                    <span class="text-[10.5px] font-medium uppercase tracking-[0.14em] text-paper/50">iPhone Store</span>
                </a>

                <div class="max-w-sm">
                    <p class="text-[11.5px] font-medium uppercase tracking-[0.16em] text-paper/50">Toko iPhone bekas</p>
                    <h2 class="mt-4 text-[32px] font-semibold leading-[1.15] tracking-tightest xl:text-[38px]">
                        iPhone bekas, kondisi jelas, harga masuk akal.
                    </h2>
                    <p class="mt-4 text-[13.5px] leading-7 text-paper/70">
                        Setiap unit dicek fungsi dan baterainya. Pembayaran diverifikasi admin, status pesanan bisa dipantau sampai selesai.
                    </p>

                    <dl class="mt-9 space-y-3 border-t border-paper/15 pt-6 text-[12.5px]">
                        <div class="flex justify-between gap-4">
                            <dt class="text-paper/50">Grade unit</dt>
                            <dd class="font-medium">Seperti baru, baik, cukup</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-paper/50">Pembayaran</dt>
                            <dd class="font-medium">Transfer, e-wallet, COD</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-paper/50">Ongkos kirim</dt>
                            <dd class="font-medium">Rp 20.000</dd>
                        </div>
                    </dl>
                </div>

                <p class="text-[11px] text-paper/40">Proyek UAS Pemrograman Web &middot; Kelompok 9</p>
            </aside>
        </div>

        @stack('scripts')
    </body>
</html>
