@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
        class="mb-5 flex items-start justify-between gap-4 rounded-lg border border-accent/25 bg-accent-soft px-4 py-3 text-[13.5px] leading-6 text-accent"
        role="status">
        <span class="flex items-start gap-2.5">
            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" />
            </svg>
            <span>{{ session('success') }}</span>
        </span>
        <button type="button" @click="show = false" class="text-lg leading-none opacity-60 transition hover:opacity-100" aria-label="Tutup notifikasi">&times;</button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 7000)"
        class="mb-5 flex items-start justify-between gap-4 rounded-lg border border-danger/25 bg-danger-soft px-4 py-3 text-[13.5px] leading-6 text-danger"
        role="alert">
        <span class="flex items-start gap-2.5">
            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 4.2 2.8 17.5A1.5 1.5 0 0 0 4.1 20h15.8a1.5 1.5 0 0 0 1.3-2.5L13.7 4.2a2 2 0 0 0-3.4 0Z" />
            </svg>
            <span>{{ session('error') }}</span>
        </span>
        <button type="button" @click="show = false" class="text-lg leading-none opacity-60 transition hover:opacity-100" aria-label="Tutup notifikasi">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-lg border border-danger/25 bg-danger-soft px-4 py-3 text-[13.5px] leading-6 text-danger" role="alert">
        <p class="font-semibold">Periksa kembali data yang diisi:</p>
        <ul class="mt-1 list-inside list-disc space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
