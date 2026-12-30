@php
    $user = auth()->user();
    $linkClass = fn (bool $active): string => 'nav-link'.($active ? ' nav-link-active' : '');
    $adminActive = request()->routeIs(
        'products.manage', 'products.create', 'products.edit',
        'categories.*', 'payments.*', 'reviews.*', 'users.*'
    );
    $canManage = $user && ($user->canManageProducts() || $user->canModerateReviews() || $user->isSuperadmin());
    $initial = $user ? strtoupper(substr($user->name, 0, 1)) : '';
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-line bg-paper/90 backdrop-blur-md">
    <nav class="container-page" aria-label="Navigasi utama">
        <div class="flex h-16 items-center gap-6">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="iCell - Beranda">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-ink text-paper shadow-card">
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <rect x="7" y="2.75" width="10" height="18.5" rx="2.5" />
                        <path stroke-linecap="round" d="M10.5 5.5h3M11 18.25h2" />
                    </svg>
                </span>
                <span class="flex flex-col leading-none">
                    <span class="text-[15px] font-semibold tracking-tight text-ink">iCell</span>
                    <span class="mt-1 hidden text-[9.5px] font-medium uppercase tracking-[0.18em] text-ink-faint sm:block">iPhone Store</span>
                </span>
            </a>

            <div class="hidden items-center gap-5 lg:flex">
                <a href="{{ route('home') }}" class="{{ $linkClass(request()->routeIs('home')) }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                <a href="{{ route('products.index') }}" class="{{ $linkClass(request()->routeIs('products.index', 'products.show')) }}" @if (request()->routeIs('products.index', 'products.show')) aria-current="page" @endif>Katalog</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="{{ $linkClass(request()->routeIs('dashboard')) }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a>
                    <a href="{{ route('orders.index') }}" class="{{ $linkClass(request()->routeIs('orders.*')) }}" @if (request()->routeIs('orders.*')) aria-current="page" @endif>Pesanan</a>

                    @if ($canManage)
                        <div class="relative" x-data="{ manage: false }" @click.outside="manage = false" @keydown.escape.window="manage = false">
                            <button type="button" @click="manage = ! manage" class="{{ $linkClass($adminActive) }} gap-1" :aria-expanded="manage">
                                Kelola
                                <svg class="h-3.5 w-3.5 transition-transform" :class="manage && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div x-show="manage" x-cloak x-transition.opacity.duration.150ms class="absolute left-0 top-full z-50 mt-3 w-56 rounded-xl border border-line bg-surface p-1.5 shadow-float">
                                <p class="px-2.5 pb-1 pt-2 text-[10.5px] font-semibold uppercase tracking-[0.12em] text-ink-faint">{{ $user->isModerator() ? 'Panel moderator' : 'Panel admin' }}</p>
                                @if ($user->canManageProducts())
                                    <a href="{{ route('products.manage') }}" class="block rounded-md px-2.5 py-2 text-[13px] font-medium text-ink-soft transition-colors hover:bg-surface-alt hover:text-ink">Kelola Produk</a>
                                @endif
                                @if ($user->isAdmin())
                                    <a href="{{ route('payments.index') }}" class="block rounded-md px-2.5 py-2 text-[13px] font-medium text-ink-soft transition-colors hover:bg-surface-alt hover:text-ink">Pembayaran</a>
                                @endif
                                @if ($user->canModerateReviews())
                                    <a href="{{ route('reviews.index') }}" class="block rounded-md px-2.5 py-2 text-[13px] font-medium text-ink-soft transition-colors hover:bg-surface-alt hover:text-ink">Ulasan</a>
                                @endif
                                @if ($user->isSuperadmin())
                                    <a href="{{ route('categories.index') }}" class="block rounded-md px-2.5 py-2 text-[13px] font-medium text-ink-soft transition-colors hover:bg-surface-alt hover:text-ink">Kategori</a>
                                    <a href="{{ route('users.index') }}" class="block rounded-md px-2.5 py-2 text-[13px] font-medium text-ink-soft transition-colors hover:bg-surface-alt hover:text-ink">Pengguna</a>
                                @endif
                            </div>
                        </div>
                    @endif
                @endauth
            </div>

            <div class="ml-auto flex items-center gap-1.5 sm:gap-2">
                <form action="{{ route('search') }}" method="GET" class="hidden md:block">
                    <label for="global-search" class="sr-only">Cari produk</label>
                    <div class="group relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.15 6.15a7.5 7.5 0 0 0 10.5 10.5Z" />
                        </svg>
                        <input id="global-search" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="Cari iPhone 13..." class="w-44 rounded-lg border border-line bg-surface-alt py-2 pl-9 pr-3 text-[13px] text-ink placeholder:text-ink-faint transition-colors focus:border-line-strong focus:bg-surface focus:outline-none focus:ring-2 focus:ring-ink/5 lg:w-56">
                    </div>
                </form>

                <x-theme-toggle />

                @auth
                    <div class="hidden sm:block">
                        <x-dropdown align="right" width="60">
                            <x-slot name="trigger">
                                <button type="button" class="inline-flex items-center gap-1.5 rounded-full p-0.5 pr-1.5 transition-colors hover:bg-surface-alt" aria-label="Menu akun">
                                    <span class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-full border border-line bg-surface-alt text-[11px] font-semibold text-ink-soft">
                                        @if ($user->photo_path)
                                            <img src="{{ Storage::url($user->photo_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                                        @else
                                            {{ $initial }}
                                        @endif
                                    </span>
                                    <svg class="h-3.5 w-3.5 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-3 pb-2.5 pt-2">
                                    <p class="truncate text-[13px] font-semibold text-ink">{{ $user->name }}</p>
                                    <p class="mt-0.5 truncate text-[11.5px] text-ink-faint">{{ '@'.$user->username }} &middot; {{ $user->roleLabel() }}</p>
                                </div>
                                <div class="my-1 h-px bg-line"></div>
                                <x-dropdown-link :href="route('profile.edit')">Profil saya</x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full rounded-md px-3 py-2 text-left text-[13px] font-medium text-ink-soft transition-colors hover:bg-surface-alt hover:text-ink">Keluar</button>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @else
                    <div class="hidden items-center gap-1 sm:flex">
                        <a href="{{ route('login') }}" class="btn-quiet btn-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-primary btn-sm">Daftar</a>
                    </div>
                @endauth

                <button type="button" @click="open = ! open" class="icon-btn lg:hidden" aria-label="Buka menu" :aria-expanded="open">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                        <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <div x-show="open" x-cloak x-transition.opacity.duration.150ms class="border-t border-line bg-surface lg:hidden">
        <div class="container-page space-y-5 py-5">
            <form action="{{ route('search') }}" method="GET">
                <label for="mobile-search" class="sr-only">Cari produk</label>
                <input id="mobile-search" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="Cari iPhone 13..." class="input input-sm">
            </form>

            @auth
                <div class="flex items-center gap-3 border-b border-line pb-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full border border-line bg-surface-alt text-[11px] font-semibold text-ink-soft">
                        @if ($user->photo_path)
                            <img src="{{ Storage::url($user->photo_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            {{ $initial }}
                        @endif
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[13px] font-semibold text-ink">{{ $user->name }}</p>
                        <p class="truncate text-[11.5px] text-ink-faint">{{ '@'.$user->username }} &middot; {{ $user->roleLabel() }}</p>
                    </div>
                </div>
            @endauth

            <div class="grid gap-0.5">
                <a href="{{ route('home') }}" class="rounded-md px-2.5 py-2.5 text-[13.5px] font-medium text-ink transition-colors hover:bg-surface-alt">Beranda</a>
                <a href="{{ route('products.index') }}" class="rounded-md px-2.5 py-2.5 text-[13.5px] font-medium text-ink transition-colors hover:bg-surface-alt">Katalog iPhone</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-md px-2.5 py-2.5 text-[13.5px] font-medium text-ink transition-colors hover:bg-surface-alt">Dashboard</a>
                    <a href="{{ route('orders.index') }}" class="rounded-md px-2.5 py-2.5 text-[13.5px] font-medium text-ink transition-colors hover:bg-surface-alt">Pesanan</a>
                @endauth
            </div>

            @auth
                @if ($canManage)
                    <div class="border-t border-line pt-4">
                        <p class="px-2.5 text-[10.5px] font-semibold uppercase tracking-[0.12em] text-ink-faint">{{ $user->isModerator() ? 'Panel moderator' : 'Panel admin' }}</p>
                        <div class="mt-2 grid gap-0.5">
                            @if ($user->canManageProducts())
                                <a href="{{ route('products.manage') }}" class="rounded-md px-2.5 py-2.5 text-[13.5px] font-medium text-ink-soft transition-colors hover:bg-surface-alt hover:text-ink">Kelola Produk</a>
                            @endif
                            @if ($user->isAdmin())
                                <a href="{{ route('payments.index') }}" class="rounded-md px-2.5 py-2.5 text-[13.5px] font-medium text-ink-soft transition-colors hover:bg-surface-alt hover:text-ink">Pembayaran</a>
                            @endif
                            @if ($user->canModerateReviews())
                                <a href="{{ route('reviews.index') }}" class="rounded-md px-2.5 py-2.5 text-[13.5px] font-medium text-ink-soft transition-colors hover:bg-surface-alt hover:text-ink">Ulasan</a>
                            @endif
                            @if ($user->isSuperadmin())
                                <a href="{{ route('categories.index') }}" class="rounded-md px-2.5 py-2.5 text-[13.5px] font-medium text-ink-soft transition-colors hover:bg-surface-alt hover:text-ink">Kategori</a>
                                <a href="{{ route('users.index') }}" class="rounded-md px-2.5 py-2.5 text-[13.5px] font-medium text-ink-soft transition-colors hover:bg-surface-alt hover:text-ink">Pengguna</a>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="grid gap-2 border-t border-line pt-4">
                    <a href="{{ route('profile.edit') }}" class="btn-secondary w-full">Profil saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-quiet w-full">Keluar</button>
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
</header>
