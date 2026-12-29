<section>
    <header>
        <h2 class="text-lg font-bold text-ink">Informasi profil</h2>
        <p class="mt-1 text-sm leading-6 text-ink-soft">Perbarui data akun dan foto profil.</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            @if ($user->photo_path)
                <img src="{{ Storage::url($user->photo_path) }}" alt="{{ $user->name }}" class="h-16 w-16 shrink-0 rounded-full border border-line object-cover">
            @else
                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-accent-soft text-lg font-bold text-accent">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            @endif
            <div class="min-w-0 flex-1">
                <x-input-label for="photo" value="Foto profil" />
                <input id="photo" type="file" name="photo" accept="image/*" class="file-input mt-1">
                <x-input-error :messages="$errors->get('photo')" class="mt-2" />
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="name" value="Nama" />
                <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>
            <div>
                <x-input-label for="username" value="Username" />
                <x-text-input id="username" name="username" type="text" class="mt-1" :value="old('username', $user->username)" required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('username')" />
            </div>
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" class="mt-1" :value="old('email', $user->email)" required autocomplete="email" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>
            <div>
                <x-input-label for="phone" value="Nomor HP" />
                <x-text-input id="phone" name="phone" type="text" class="mt-1" :value="old('phone', $user->phone)" />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="address" value="Alamat" />
                <textarea id="address" name="address" rows="3" class="input mt-1">{{ old('address', $user->address) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('address')" />
            </div>
        </div>

        <div class="flex items-center gap-4 border-t border-line pt-5">
            <button type="submit" class="btn-primary">Simpan</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-[13px] font-semibold text-success">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
