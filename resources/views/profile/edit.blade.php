<x-app-layout title="Profil Saya">
    <div class="container-page py-8 sm:py-10">
        <div class="mx-auto max-w-3xl">
            <div>
                <h1 class="page-title">Profil Saya</h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-ink-soft">Kelola informasi akun, foto profil, dan keamanan password.</p>
            </div>

            <div class="mt-6 space-y-6">
                <div class="card-pad sm:p-7">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="card-pad sm:p-7">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="rounded-2xl border border-danger/25 bg-danger-soft/50 p-5 sm:p-7">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
