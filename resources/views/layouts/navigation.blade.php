@php
    $user = auth()->user();
    $navClass = fn (bool $active): string => $active
        ? 'text-indigo-600 dark:text-indigo-400 font-semibold'
        : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white';
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-gray-200 bg-white/95 backdrop-blur dark:border-gray-800 dark:bg-gray-900/95">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex min-w-0 items-center gap-6">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-sm font-bold text-white">iS</span>
                    <span class="text-lg font-bold tracking-tight text-gray-900 dark:text-white">iSecond</span>
                </a>

                <div class="hidden items-center gap-5 lg:flex">
                    <a href="{{ route('home') }}" class="text-sm {{ $navClass(request()->routeIs('home')) }}">Beranda</a>
                    <a href="{{ route('products.index') }}" class="text-sm {{ $navClass(request()->routeIs('products.index', 'products.show')) }}">Produk</a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="text-sm {{ $navClass(request()->routeIs('dashboard')) }}">Dashboard</a>
                        <a href="{{ route('orders.index') }}" class="text-sm {{ $navClass(request()->routeIs('orders.*')) }}">Pesanan</a>

                        @if ($user->canManageProducts())
                            <a href="{{ route('products.manage') }}" class="text-sm {{ $navClass(request()->routeIs('products.manage', 'products.create', 'products.edit')) }}">Kelola Produk</a>
                        @endif

                        @if ($user->isAdmin())
                            <a href="{{ route('categories.index') }}" class="text-sm {{ $navClass(request()->routeIs('categories.*')) }}">Kategori</a>
                            <a href="{{ route('payments.index') }}" class="text-sm {{ $navClass(request()->routeIs('payments.*')) }}">Pembayaran</a>
                            <a href="{{ route('reviews.index') }}" class="text-sm {{ $navClass(request()->routeIs('reviews.index')) }}">Ulasan</a>
                        @endif

                        @if ($user->isSuperadmin())
                            <a href="{{ route('users.index') }}" class="text-sm {{ $navClass(request()->routeIs('users.*')) }}">Pengguna</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="flex items-center gap-2">
                <form action="{{ route('search') }}" method="GET" class="hidden md:block">
                    <label for="global-search" class="sr-only">Cari produk</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.15 6.15a7.5 7.5 0 0 0 10.5 10.5Z" />
                        </svg>
                        <input id="global-search" name="q" value="{{ request('q') }}" placeholder="Cari iPhone..." class="w-44 rounded-full border-gray-300 bg-gray-50 py-2 pl-9 pr-3 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 lg:w-56">
                    </div>
                </form>

                <button type="button"
                    x-data="{ dark: document.documentElement.classList.contains('dark') }"
                    @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); localStorage.theme = dark ? 'dark' : 'light'"
                    class="rounded-full p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white"
                    aria-label="Ganti mode gelap">
                    <svg x-show="!dark" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
                    </svg>
                    <svg x-show="dark" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.06 16.94l-1.42 1.42m12.72 0-1.42-1.42M7.06 7.06 5.64 5.64M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
                    </svg>
                </button>

                @auth
                    <div class="hidden sm:block">
                        <x-dropdown align="right" width="56">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white py-1.5 pl-2 pr-3 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                                    <span class="flex h-7 w-7 items-center justify-center overflow-hidden rounded-full bg-indigo-100 text-xs font-bold text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300">
                                        @if ($user->photo_path)
                                            <img src="{{ Storage::url($user->photo_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                                        @else
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        @endif
                                    </span>
                                    <span class="max-w-28 truncate">{{ $user->name }}</span>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-4 py-2">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ '@'.$user->username }}</p>
                                    <span class="mt-1 inline-flex rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">{{ $user->roleLabel() }}</span>
                                </div>
                                <x-dropdown-link :href="route('profile.edit')">Profil Saya</x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @else
                    <div class="hidden items-center gap-2 sm:flex">
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Masuk</a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Daftar</a>
                    </div>
                @endauth

                <button @click="open = !open" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800 lg:hidden" aria-label="Buka menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-cloak class="border-t border-gray-200 bg-white px-4 py-4 dark:border-gray-800 dark:bg-gray-900 lg:hidden">
        <form action="{{ route('search') }}" method="GET" class="mb-3">
            <input name="q" value="{{ request('q') }}" placeholder="Cari iPhone..." class="w-full rounded-lg border-gray-300 bg-gray-50 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
        </form>
        @auth
            <div class="mb-3 flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-800 dark:bg-gray-800/60">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-indigo-100 text-sm font-bold text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300">
                    @if ($user->photo_path)
                        <img src="{{ Storage::url($user->photo_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-gray-900 dark:text-white">{{ $user->name }}</p>
                    <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ '@'.$user->username }} &middot; {{ $user->roleLabel() }}</p>
                </div>
            </div>
        @endauth
        <div class="grid gap-1">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Beranda</a>
            <a href="{{ route('products.index') }}" class="rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Produk</a>
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Dashboard</a>
                <a href="{{ route('orders.index') }}" class="rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Pesanan</a>
                @if ($user->canManageProducts())
                    <a href="{{ route('products.manage') }}" class="rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Kelola Produk</a>
                @endif
                @if ($user->isAdmin())
                    <a href="{{ route('categories.index') }}" class="rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Kategori</a>
                    <a href="{{ route('payments.index') }}" class="rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Pembayaran</a>
                    <a href="{{ route('reviews.index') }}" class="rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Ulasan</a>
                @endif
                @if ($user->isSuperadmin())
                    <a href="{{ route('users.index') }}" class="rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Pengguna</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-900/20">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-indigo-600 dark:text-indigo-400">Daftar</a>
            @endauth
        </div>
    </div>
</nav>
