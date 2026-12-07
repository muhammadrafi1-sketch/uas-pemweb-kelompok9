<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->safe()->except('photo');
        $newPhoto = null;
        $oldPhoto = $user->photo_path;

        try {
            if ($request->hasFile('photo')) {
                $newPhoto = Storage::disk('public')->putFile('profiles', $request->file('photo'));
                $data['photo_path'] = $newPhoto;
            }

            $user->fill($data);

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();

            if ($newPhoto && $oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }

            return Redirect::route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
        } catch (Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            report($exception);

            return Redirect::route('profile.edit')->with('error', 'Profil gagal diperbarui.');
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        try {
            Auth::logout();

            $user->delete();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return Redirect::to('/')->with('success', 'Akun berhasil dihapus.');
        } catch (QueryException) {
            Auth::login($user);

            return Redirect::route('profile.edit')
                ->with('error', 'Akun tidak dapat dihapus karena masih memiliki data transaksi.');
        }
    }
}
