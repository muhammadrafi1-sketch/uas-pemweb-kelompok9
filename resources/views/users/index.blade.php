<x-app-layout title="Kelola Pengguna">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Superadmin</p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">Kelola pengguna</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Atur role dan status aktif setiap akun.</p>
        </div>

        <form method="GET" action="{{ route('users.index') }}" class="mt-6 grid gap-3 rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900 md:grid-cols-4">
            <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama, username, atau email..." class="rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            <select name="role" class="rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                <option value="">Semua role</option>
                @foreach (\App\Models\User::ROLES as $role)
                    <option value="{{ $role }}" @selected(($filters['role'] ?? '') === $role)>{{ \App\Models\User::ROLE_LABELS[$role] ?? $role }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                <option value="">Semua status</option>
                <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Nonaktif</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Filter</button>
                <a href="{{ route('users.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Reset</a>
            </div>
        </form>

        <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-800/60 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Aktivitas</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($users as $user)
                            <tr x-data="{ editOpen: false }">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ '@'.$user->username }} &middot; {{ $user->email }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    @php($roleClasses = match ($user->role) {
                                        'superadmin' => 'bg-violet-100 text-violet-800 dark:bg-violet-900/40 dark:text-violet-300',
                                        'admin' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300',
                                        'seller' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300',
                                        default => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                    })
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $roleClasses }}">{{ $user->roleLabel() }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400">
                                    {{ $user->purchases_count }} pembelian &middot; {{ $user->sales_count }} penjualan &middot; {{ $user->products_count }} produk
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $user->is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300' }}">
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" @click="editOpen = true" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Atur</button>

                                    <div x-show="editOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 p-4">
                                        <div @click.outside="editOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 text-left shadow-xl dark:bg-gray-900">
                                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Atur pengguna</h2>
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $user->name }}</p>

                                            <form method="POST" action="{{ route('users.update', $user) }}" class="mt-4 space-y-4">
                                                @csrf
                                                @method('patch')
                                                <div>
                                                    <x-input-label for="role_{{ $user->id }}" value="Role" />
                                                    <select id="role_{{ $user->id }}" name="role" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                                                        @foreach (\App\Models\User::ROLES as $role)
                                                            <option value="{{ $role }}" @selected($user->role === $role)>{{ \App\Models\User::ROLE_LABELS[$role] ?? $role }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <x-input-label for="status_{{ $user->id }}" value="Status akun" />
                                                    <select id="status_{{ $user->id }}" name="is_active" class="mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                                                        <option value="1" @selected($user->is_active)>Aktif</option>
                                                        <option value="0" @selected(! $user->is_active)>Nonaktif</option>
                                                    </select>
                                                </div>
                                                <div class="flex justify-end gap-3">
                                                    <button type="button" @click="editOpen = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-200">Batal</button>
                                                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-10 text-center text-gray-500 dark:text-gray-400">Belum ada pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">{{ $users->links() }}</div>
    </div>
</x-app-layout>
