@props(['product', 'compact' => false])

@php
    $palette = [
        'midnight' => ['body' => '#2E2F32', 'edge' => '#4E5054', 'camera' => '#1F2022'],
        'starlight' => ['body' => '#DCD4C5', 'edge' => '#F1ECE2', 'camera' => '#BFB5A4'],
        'blue' => ['body' => '#4A6178', 'edge' => '#7089A1', 'camera' => '#34495D'],
        'purple' => ['body' => '#74647D', 'edge' => '#9988A3', 'camera' => '#574A60'],
        'red' => ['body' => '#93423C', 'edge' => '#B75C54', 'camera' => '#6E2E2A'],
        'green' => ['body' => '#536B5C', 'edge' => '#7B9484', 'camera' => '#3B5042'],
    ];

    $tone = $palette[strtolower((string) $product->color)] ?? ['body' => '#6D675D', 'edge' => '#938C80', 'camera' => '#4F4A42'];

    $hasExplicitSize = preg_match('/(?:^|\s)(?:size|[wh])-[^\s]+/', (string) $attributes->get('class', '')) === 1;
    $fillClass = $hasExplicitSize ? '' : 'h-full w-full';
@endphp

@if ($product->image_path)
    <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" {{ $attributes->merge(['class' => trim($fillClass . ' object-cover')]) }}>
@else
    <div {{ $attributes->merge(['class' => trim('relative flex items-center justify-center overflow-hidden bg-surface-alt ' . $fillClass)]) }}>
        @unless ($compact)
            <div class="pointer-events-none absolute inset-3 rounded-[6px] border border-line/70"></div>
            <div class="pointer-events-none absolute inset-x-3 top-1/2 h-px bg-line/50"></div>
            <span class="absolute left-5 top-5 text-[10px] font-medium uppercase tracking-[0.18em] text-ink-faint">
                Unit {{ str_pad((string) $product->id, 2, '0', STR_PAD_LEFT) }}
            </span>
        @endunless

        <svg viewBox="0 0 120 180" class="relative w-auto {{ $compact ? 'h-[82%]' : 'h-[74%] max-h-[360px] drop-shadow-[0_20px_22px_rgba(28,24,18,0.18)]' }}" role="img" aria-label="Ilustrasi {{ $product->name }}">
            <ellipse cx="60" cy="170" rx="34" ry="4.5" fill="#1c1812" fill-opacity="0.14" />
            <rect x="27" y="10" width="66" height="150" rx="14" fill="{{ $tone['body'] }}" stroke="{{ $tone['edge'] }}" stroke-width="1.5" />
            <rect x="31" y="14" width="58" height="142" rx="11" fill="none" stroke="#ffffff" stroke-opacity="0.16" />

            <rect x="33" y="16" width="33" height="35" rx="9" fill="{{ $tone['camera'] }}" />
            <circle cx="43" cy="26" r="6.6" fill="#17181A" stroke="#ffffff" stroke-opacity="0.2" stroke-width="1" />
            <circle cx="43" cy="26" r="3" fill="#2F3B45" />
            <circle cx="56" cy="39" r="6.6" fill="#17181A" stroke="#ffffff" stroke-opacity="0.2" stroke-width="1" />
            <circle cx="56" cy="39" r="3" fill="#2F3B45" />
            <circle cx="43" cy="26.8" r="1.2" fill="#8FA6B8" fill-opacity="0.85" />
            <circle cx="56" cy="39.8" r="1.2" fill="#8FA6B8" fill-opacity="0.85" />
            <circle cx="56" cy="24" r="2.2" fill="#F1E8D8" fill-opacity="0.5" />

            <rect x="93" y="44" width="2.5" height="22" rx="1.2" fill="{{ $tone['edge'] }}" />
            <rect x="24.5" y="36" width="2.5" height="14" rx="1.2" fill="{{ $tone['edge'] }}" />
            <rect x="24.5" y="54" width="2.5" height="22" rx="1.2" fill="{{ $tone['edge'] }}" />

            <path d="M35 110c8 6 16 9 25 9s17-3 25-9" fill="none" stroke="#ffffff" stroke-opacity="0.12" stroke-width="1" stroke-linecap="round" />
        </svg>

        @unless ($compact)
            <span class="absolute bottom-5 left-5 text-[10px] font-medium uppercase tracking-[0.18em] text-ink-faint">
                {{ $product->color }}
            </span>
            <span class="absolute bottom-5 right-5 text-[10px] font-medium uppercase tracking-[0.18em] text-ink-faint">
                {{ $product->storage }}
            </span>
        @endunless
    </div>
@endif
