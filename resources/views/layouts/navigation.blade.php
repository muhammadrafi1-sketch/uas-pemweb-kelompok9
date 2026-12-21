@php
    $user = auth()->user();
    $navClass = fn (bool $active): string => 'nav-link'.($active ? ' nav-link-active' : '');
    $adminActive = request()->routeIs(
        'products.manage', 'products.create', 'products.edit',
        'categories.*', 'payments.*', 'reviews.*', 'users.*'
    );
    $initial = $user ? strtoupper(substr($user->name, 0, 1)) : '';
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-line bg-paper/90 backdrop-blur-md">
    <div class="container-page">
        <div class="flex h-[72px] items-center justify-between gap-5">
            <div class="flex min-w-0 items-center gap-9">
                <a href="{{ route('home') }}" class="flex shrink-0 items-baseline gap-2.5" aria-label="iSecond — Beranda">
                    <span class="font-display text-[30px] leading-none tracking-[-0.02em] text-ink">iSecond<span class="text-accent">.</span></span>
                    <span class="hidden text-[9px] font-semibold uppercase tracking-[0.24em] text-ink-faint xl:inline">Pre-owned</span>
                </a>

                <div class="hidden items-center gap-7 lg:flex">
                    <a href="{{ route('home') }}" class="{{ $navClass(request()->routeIs('home')) }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                    <a href="{{ route('products.index') }}" class="{{ $navClass(request()->routeIs('products.index', 'products.show')) }}" @if (request()->routeIs('products.index', 'products.show')) aria-current="page" @endif>Produk</a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="{{ $navClass(request()->routeIs('dashboard')) }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a>
                        <a href="{{ route('orders.index') }}" class="{{ $navClass(request()->routeIs('orders.*')) }}" @if (request()->routeIs('orders.*')) aria-current="page" @endif>Pesanan</a>

                        @if ($user->canManageProducts() || $user->isAdmin() || $user->isSuperadmin())
                            <div class="relative" x-data="{ manage: false }" @click.outside="manage = false" @keydown.escape.window="manage = false">
                                <button type="button" @click="manage = ! manage" class="{{ $navClass($adminActive) }} inline-flex items-center gap-1.5" :aria-expanded="manage">
                                    Kelola
                                    <svg class="h-3.5 w-3.5 transition duration-200" :class="manage && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <div x-show="manage" x-cloak
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 -translate-y-1"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="absolute left-0 top-full z-50 mt-3 w-56 rounded-lg border border-line bg-surface p-1.5 shadow-float">
                                    <p class="px-3 pb-1.5 pt-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-faint">Panel admin</p>
                                    @if ($user->canManageProducts())
                                        <a href="{{ route('products.manage') }}" class="block rounded-md px-3 py-2 text-[13.5px] font-medium text-ink-soft transition hover:bg-surface-alt hover:text-ink">Kelola Produk</a>
                                    @endif
                                    @if ($user->isAdmin())
                                        <a href="{{ route('categories.index') }}" class="block rounded-md px-3 py-2 text-[13.5px] font-medium text-ink-soft transition hover:bg-surface-alt hover:text-ink">Kategori</a>
                                        <a href="{{ route('payments.index') }}" class="block rounded-md px-3 py-2 text-[13.5px] font-medium text-ink-soft transition hover:bg-surface-alt hover:text-ink">Pembayaran</a>
                                        <a href="{{ route('reviews.index') }}" class="block rounded-md px-3 py-2 text-[13.5px] font-medium text-ink-soft transition hover:bg-surface-alt hover:text-ink">Ulasan</a>
                                    @endif
                                    @if ($user->isSuperadmin())
                                        <a href="{{ route('users.index') }}" class="block rounded-md px-3 py-2 text-[13.5px] font-medium text-ink-soft transition hover:bg-surface-alt hover:text-ink">Pengguna</a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2">
                <form action="{{ route('search') }}" method="GET" class="hidden md:block">
                    <label for="global-search" class="sr-only">Cari produk</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.15 6.15a7.5 7.5 0 0 0 10.5 10.5Z" />
                        </svg>
                        <input id="global-search" name="q" value="{{ request('q') }}" placeholder="Cari iPhone..." class="w-40 rounded-md border border-line bg-surface-alt/60 py-2 pl-9 pr-3 text-[13px] text-ink placeholder:text-ink-faint transition focus:border-accent focus:bg-surface focus:outline-none focus:ring-2 focus:ring-accent/20 lg:w-52">
                    </div>
                </form>

                <x-theme-toggle />

                @auth
                    <div class="hidden sm:block">
                        <x-dropdown align="right" width="60">
                            <x-slot name="trigger">
                                <button type="button" class="inline-flex items-center gap-2 rounded-md py-1.5 pl-1.5 pr-2 text-sm text-ink-soft transition hover:bg-surface-alt hover:text-ink" aria-label="Menu akun">
                                    <span class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-full border border-line bg-accent-soft text-[11px] font-semibold text-accent">
                                        @if ($user->photo_path)
                                            <img src="{{ Storage::url($user->photo_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                                        @else
                                            {{ $initial }}
                                        @endif
                                    </span>
                                    <span class="hidden max-w-24 truncate text-[13px] font-medium xl:inline">{{ $user->name }}</span>
                                    <svg class="h-3.5 w-3.5 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-3 pb-2.5 pt-2">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $user->name }}</p>
                                    <p class="mt-0.5 truncate text-xs text-ink-faint">{{ '@'.$user->username }} &middot; {{ $user->roleLabel() }}</p>
                                </div>
                                <div class="my-1 h-px bg-line"></div>
                                <x-dropdown-link :href="route('profile.edit')">Profil Saya</x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full rounded-md px-3 py-2 text-left text-[13.5px] font-medium leading-5 text-danger transition hover:bg-danger-soft">Keluar</button>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @else
                    <div class="hidden items-center gap-2 sm:flex">
                        <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-[13.5px] font-medium text-ink-soft transition hover:text-ink">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-primary btn-sm">Daftar</a>
                    </div>
                @endauth

                <button type="button" @click="open = ! open" class="icon-btn lg:hidden" aria-label="Buka menu" :aria-expanded="open">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                        <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menu seluler --}}
    <div x-show="open" x-cloak x-transition.opacity class="border-t border-line bg-paper lg:hidden">
        <div class="container-page space-y-5 py-5">
            <form action="{{ route('search') }}" method="GET">
                <label for="mobile-search" class="sr-only">Cari produk</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.15 6.15a7.5 7.5 0 0 0 10.5 10.5Z" />
                    </svg>
                    <input id="mobile-search" name="q" value="{{ request('q') }}" placeholder="Cari iPhone..." class="input py-2.5 pl-9">
                </div>
            </form>

            @auth
                <div class="flex items-center gap-3 border-y border-line py-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full border border-line bg-accent-soft text-xs font-semibold text-accent">
                        @if ($user->photo_path)
                            <img src="{{ Storage::url($user->photo_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            {{ $initial }}
                        @endif
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-ink">{{ $user->name }}</p>
                        <p class="truncate text-xs text-ink-faint">{{ '@'.$user->username }} &middot; {{ $user->roleLabel() }}</p>
                    </div>
                </div>
            @endauth

            <div class="grid gap-0.5">
                <a href="{{ route('home') }}" class="rounded-md px-2 py-2.5 text-sm font-medium text-ink transition hover:bg-surface-alt">Beranda</a>
                <a href="{{ route('products.index') }}" class="rounded-md px-2 py-2.5 text-sm font-medium text-ink transition hover:bg-surface-alt">Produk</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-md px-2 py-2.5 text-sm font-medium text-ink transition hover:bg-surface-alt">Dashboard</a>
                    <a href="{{ route('orders.index') }}" class="rounded-md px-2 py-2.5 text-sm font-medium text-ink transition hover:bg-surface-alt">Pesanan</a>
                @endauth
            </div>

            @auth
                @if ($user->canManageProducts() || $user->isAdmin() || $user->isSuperadmin())
                    <div class="border-t border-line pt-4">
                        <p class="px-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-faint">Panel admin</p>
                        <div class="mt-2 grid gap-0.5">
                            @if ($user->canManageProducts())
                                <a href="{{ route('products.manage') }}" class="rounded-md px-2 py-2.5 text-sm font-medium text-ink-soft transition hover:bg-surface-alt hover:text-ink">Kelola Produk</a>
                            @endif
                            @if ($user->isAdmin())
                                <a href="{{ route('categories.index') }}" class="rounded-md px-2 py-2.5 text-sm font-medium text-ink-soft transition hover:bg-surface-alt hover:text-ink">Kategori</a>
                                <a href="{{ route('payments.index') }}" class="rounded-md px-2 py-2.5 text-sm font-medium text-ink-soft transition hover:bg-surface-alt hover:text-ink">Pembayaran</a>
                                <a href="{{ route('reviews.index') }}" class="rounded-md px-2 py-2.5 text-sm font-medium text-ink-soft transition hover:bg-surface-alt hover:text-ink">Ulasan</a>
                            @endif
                            @if ($user->isSuperadmin())
                                <a href="{{ route('users.index') }}" class="rounded-md px-2 py-2.5 text-sm font-medium text-ink-soft transition hover:bg-surface-alt hover:text-ink">Pengguna</a>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="grid gap-2 border-t border-line pt-4">
                    <a href="{{ route('profile.edit') }}" class="btn-secondary w-full">Profil Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-quiet w-full justify-start text-danger hover:bg-danger-soft hover:text-danger">Keluar</button>
                    </form>
                </div>
            @else
                <div class="grid grid-cols-2 gap-2 border-t border-line pt-4">
                    <a href="{{ route('login') }}" class="btn-secondary w-full">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary w-full">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
