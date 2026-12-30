<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Throwable;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage-users');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'in:'.implode(',', User::ROLES)],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $users = User::query()
            ->withCount(['purchases', 'sales', 'products'])
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            }))
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when(($filters['status'] ?? null) === 'active', fn ($query) => $query->where('is_active', true))
            ->when(($filters['status'] ?? null) === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'filters'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('manage-users');

        if ($user->is($request->user()) && ! $request->boolean('is_active')) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        if ($user->is($request->user()) && $request->string('role')->toString() !== User::ROLE_SUPERADMIN) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
        }

        if ($user->isSuperadmin()
            && $request->string('role')->toString() !== User::ROLE_SUPERADMIN
            && User::where('role', User::ROLE_SUPERADMIN)->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu akun superadmin.');
        }

        try {
            $user->update($request->validated());

            return back()->with('success', 'Data pengguna berhasil diperbarui.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Data pengguna gagal diperbarui.');
        }
    }
}
