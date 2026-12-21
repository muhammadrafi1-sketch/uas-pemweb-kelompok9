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
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-paper font-sans text-ink antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)]">
            {{-- Panel editorial (desktop) --}}
            <aside class="relative hidden overflow-hidden bg-[#1D372D] text-[#F4EFE5] lg:flex lg:flex-col lg:justify-between lg:p-12 xl:p-16">
                <div class="pointer-events-none absolute inset-y-0 right-12 w-px bg-white/10"></div>
                <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-10 -right-10 h-64 w-64 rounded-full border border-white/10"></div>

                <a href="{{ route('home') }}" class="relative flex items-baseline gap-2.5">
                    <span class="font-display text-[34px] leading-none tracking-[-0.02em]">iSecond<span class="text-[#D8B37A]">.</span></span>
                    <span class="text-[9px] font-semibold uppercase tracking-[0.24em] text-white/45">Pre-owned</span>
                </a>

                <div class="relative max-w-lg">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#D8B37A]">Unit terkurasi, harga wajar</p>
                    <p class="mt-5 font-display text-[52px] leading-[0.98] tracking-[-0.02em] xl:text-[64px]">
                        iPhone bekas yang <em class="italic text-[#E7D3AF]">jelas</em> kondisinya.
                    </p>
                    <p class="mt-6 max-w-md text-[15px] leading-7 text-white/65">
                        Setiap unit dicek fungsi dan baterainya. Pembayaran diverifikasi admin, status pesanan bisa dipantau sampai selesai.
                    </p>
                </div>

                <div class="relative grid max-w-lg grid-cols-3 gap-6 border-t border-white/10 pt-6 text-[10.5px] font-medium uppercase tracking-[0.16em] text-white/45">
                    <span>Kondisi terukur</span>
                    <span>Bayar terverifikasi</span>
                    <span>Riwayat jelas</span>
                </div>
            </aside>

            {{-- Kolom formulir --}}
            <div class="flex min-h-screen flex-col bg-paper">
                <div class="flex items-center justify-between px-5 py-5 sm:px-8 lg:justify-end lg:px-12">
                    <a href="{{ route('home') }}" class="flex items-baseline gap-2 lg:hidden">
                        <span class="font-display text-[30px] leading-none tracking-[-0.02em] text-ink">iSecond<span class="text-accent">.</span></span>
                    </a>
                    <x-theme-toggle />
                </div>

                <main class="flex flex-1 items-center justify-center px-5 pb-12 pt-2 sm:px-8 lg:px-12">
                    <div class="w-full max-w-[420px]">
                        @include('partials.flash')
                        {{ $slot }}
                    </div>
                </main>

                <div class="px-5 pb-6 text-center text-[10.5px] uppercase tracking-[0.18em] text-ink-faint sm:px-8 lg:px-12">
                    &copy; {{ now()->year }} iSecond &middot; Kelompok 9
                </div>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
