<x-app-layout title="Profil Saya">
    <div class="container-page py-10 sm:py-14">
        <div class="mx-auto max-w-3xl">
            <div class="border-b border-line pb-8">
                <p class="eyebrow">Akun</p>
                <h1 class="page-title mt-4">Profil saya.</h1>
                <p class="mt-4 max-w-lg text-[15px] leading-7 text-ink-soft">Kelola informasi akun, foto profil, dan keamanan password.</p>
            </div>

            <div class="mt-8 space-y-6">
                <div class="card-pad sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="card-pad sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="rounded-xl border border-danger/25 bg-danger-soft/40 p-5 sm:p-8">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
