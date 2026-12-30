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
    <body class="min-h-screen bg-paper font-sans text-ink antialiased">
        <div class="relative flex min-h-screen flex-col overflow-hidden">
            <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                <div class="absolute inset-0 bg-gradient-to-br from-accent-soft via-paper to-surface-alt"></div>
                <div class="absolute -left-28 -top-28 h-[26rem] w-[26rem] rounded-full bg-accent/10 blur-3xl"></div>
                <div class="absolute -bottom-40 -right-24 h-[30rem] w-[30rem] rounded-full bg-ink/[0.06] blur-3xl"></div>
            </div>

            <header class="mx-auto flex w-full max-w-6xl items-center justify-between px-5 py-3.5 sm:px-8">
                <a href="{{ route('home') }}" class="group flex items-center gap-2.5" aria-label="iCell - Beranda">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-ink text-paper shadow-card">
                        <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <rect x="7" y="2.75" width="10" height="18.5" rx="2.5" />
                            <path stroke-linecap="round" d="M10.5 5.5h3M11 18.25h2" />
                        </svg>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="text-[15px] font-semibold tracking-tight text-ink">iCell</span>
                        <span class="mt-1 text-[9.5px] font-medium uppercase tracking-[0.18em] text-ink-faint">iPhone Store</span>
                    </span>
                </a>
                <x-theme-toggle />
            </header>

            <main class="flex flex-1 items-center justify-center px-4 py-4 sm:px-6 sm:py-5 lg:py-2">
                <div class="grid w-full max-w-6xl overflow-hidden rounded-3xl border border-line bg-surface shadow-float lg:grid-cols-[minmax(0,470px)_minmax(0,1fr)]">
                    <section class="flex flex-col justify-center px-6 py-8 sm:px-10 sm:py-9 lg:px-12 lg:py-10">
                        <div class="w-full">
                            @include('partials.flash')
                            {{ $slot }}
                        </div>
                    </section>

                    <aside class="relative hidden overflow-hidden bg-gradient-to-br from-[#e8f2ff] via-[#f5f9ff] to-white lg:flex lg:flex-col lg:justify-between">
                        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                            <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-[#0071e3]/10 blur-3xl"></div>
                            <div class="absolute -bottom-24 -left-16 h-64 w-64 rounded-full bg-[#f5a623]/10 blur-3xl"></div>
                        </div>

                        <div class="relative flex items-center justify-between px-8 pt-7 xl:px-10">
                            <span class="inline-flex items-center gap-2 rounded-full border border-slate-900/10 bg-white/70 px-3 py-1.5 text-[10.5px] font-medium uppercase tracking-[0.14em] text-slate-600 backdrop-blur">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#0071e3]"></span>
                                Koleksi iPhone bekas
                            </span>
                        </div>

                        <div class="relative flex flex-1 items-center justify-center px-4 py-2">
                            <img src="{{ asset('images/auth-hero.png') }}" alt="Ilustrasi iPhone bekas iCell" class="w-full max-w-[600px] select-none mix-blend-multiply" loading="lazy" draggable="false">
                        </div>

                        <div class="relative px-8 pb-7 xl:px-10 xl:pb-8">
                            <h2 class="text-[20px] font-semibold leading-snug tracking-tight text-slate-900 xl:text-[22px]">
                                iPhone bekas, kondisi jelas, harga masuk akal.
                            </h2>
                            <p class="mt-1.5 max-w-md text-[12.5px] leading-6 text-slate-600">
                                Setiap unit diperiksa fungsi dan baterainya sebelum dijual, dengan pembayaran yang diverifikasi admin.
                            </p>
                        </div>
                    </aside>
                </div>
            </main>

            <p class="px-5 pb-4 text-center text-xs text-ink-faint">
                &copy; {{ now()->year }} iCell. Semua hak dilindungi.
            </p>
        </div>

        @stack('scripts')
    </body>
</html>
