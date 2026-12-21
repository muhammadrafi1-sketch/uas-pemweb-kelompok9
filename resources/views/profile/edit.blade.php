<x-app-layout title="Profil Saya">
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Akun</p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">Profil saya</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Kelola informasi akun, foto profil, dan keamanan password.</p>
        </div>

        <div class="mt-6 space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                @include('profile.partials.update-password-form')
            </div>

            <div class="rounded-2xl border border-rose-200 bg-white p-6 dark:border-rose-900/60 dark:bg-gray-900">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
