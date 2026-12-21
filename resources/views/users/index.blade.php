<x-app-layout title="Kelola Pengguna">
    <div class="container-page py-10 sm:py-14">
        <div class="border-b border-line pb-8">
            <p class="eyebrow">Superadmin</p>
            <h1 class="page-title mt-4">Kelola pengguna.</h1>
            <p class="mt-4 max-w-lg text-[15px] leading-7 text-ink-soft">Atur role dan status aktif setiap akun.</p>
        </div>

        <form method="GET" action="{{ route('users.index') }}" class="mt-8 grid gap-4 md:grid-cols-12 md:items-end">
            <div class="md:col-span-4">
                <label for="q" class="field-label">Cari pengguna</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama, username, atau email..." class="input input-sm">
            </div>
            <div class="md:col-span-3">
                <label for="role" class="field-label">Role</label>
                <select id="role" name="role" class="input input-sm">
                    <option value="">Semua role</option>
                    @foreach (\App\Models\User::ROLES as $role)
                        <option value="{{ $role }}" @selected(($filters['role'] ?? '') === $role)>{{ \App\Models\User::ROLE_LABELS[$role] ?? $role }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="input input-sm">
                    <option value="">Semua status</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Nonaktif</option>
                </select>
            </div>
            <div class="flex items-center gap-2 md:col-span-3 md:justify-end">
                <button type="submit" class="btn-primary btn-sm">Filter</button>
                <a href="{{ route('users.index') }}" class="btn-quiet btn-sm px-2.5">Reset</a>
            </div>
        </form>

        <div class="table-shell mt-8">
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead class="table-head">
                        <tr>
                            <th class="th">Pengguna</th>
                            <th class="th">Role</th>
                            <th class="th">Aktivitas</th>
                            <th class="th">Status</th>
                            <th class="th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($users as $user)
                            <tr x-data="{ editOpen: false }" class="transition hover:bg-surface-alt/40">
                                <td class="td">
                                    <p class="font-medium text-ink">{{ $user->name }}</p>
                                    <p class="mt-0.5 text-xs text-ink-faint">{{ '@'.$user->username }} &middot; {{ $user->email }}</p>
                                </td>
                                <td class="td">
                                    @php($roleClasses = match ($user->role) {
                                        'superadmin' => 'badge-warn',
                                        'admin' => 'badge-info',
                                        default => 'badge-neutral',
                                    })
                                    <span class="badge {{ $roleClasses }}">{{ $user->roleLabel() }}</span>
                                </td>
                                <td class="td text-xs leading-5 text-ink-faint">
                                    {{ $user->purchases_count }} pembelian &middot; {{ $user->sales_count }} pesanan dikelola &middot; {{ $user->products_count }} produk
                                </td>
                                <td class="td">
                                    <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="td text-right">
                                    <button type="button" @click="editOpen = true" class="link text-[13px]">Atur</button>

                                    <div x-show="editOpen" x-cloak class="dialog-overlay" @keydown.escape.window="editOpen = false">
                                        <div @click.outside="editOpen = false" class="dialog-panel">
                                            <h2 class="font-display text-2xl leading-none text-ink">Atur pengguna</h2>
                                            <p class="mt-2 text-sm text-ink-faint">{{ $user->name }}</p>

                                            <form method="POST" action="{{ route('users.update', $user) }}" class="mt-5 space-y-4">
                                                @csrf
                                                @method('patch')
                                                <div>
                                                    <x-input-label for="role_{{ $user->id }}" value="Role" />
                                                    <select id="role_{{ $user->id }}" name="role" class="input mt-1">
                                                        @foreach (\App\Models\User::ROLES as $role)
                                                            <option value="{{ $role }}" @selected($user->role === $role)>{{ \App\Models\User::ROLE_LABELS[$role] ?? $role }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <x-input-label for="status_{{ $user->id }}" value="Status akun" />
                                                    <select id="status_{{ $user->id }}" name="is_active" class="input mt-1">
                                                        <option value="1" @selected($user->is_active)>Aktif</option>
                                                        <option value="0" @selected(! $user->is_active)>Nonaktif</option>
                                                    </select>
                                                </div>
                                                <div class="flex justify-end gap-3 border-t border-line pt-5">
                                                    <button type="button" @click="editOpen = false" class="btn-secondary btn-sm">Batal</button>
                                                    <button type="submit" class="btn-primary btn-sm">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-ink-faint">Belum ada pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-10">{{ $users->links() }}</div>
    </div>
</x-app-layout>
