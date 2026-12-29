@props(['product', 'compact' => false])

@php
    $palette = [
        'midnight' => ['#272C37', '#444C5C', '#171B23'],
        'starlight' => ['#E8E2D7', '#F7F3EC', '#CEC5B4'],
        'blue' => ['#40608A', '#6B8CB8', '#2B4363'],
        'purple' => ['#6F5E88', '#9685B0', '#52436A'],
        'red' => ['#A4322F', '#C95753', '#7A2321'],
        'green' => ['#3F6C58', '#689680', '#2D5040'],
    ];

    [$body, $edge, $camera] = $palette[strtolower((string) $product->color)] ?? ['#5C626D', '#858C98', '#42474F'];

    $hasExplicitSize = preg_match('/(?:^|\s)(?:size|[wh])-[^\s]+/', (string) $attributes->get('class', '')) === 1;
    $fillClass = $hasExplicitSize ? '' : 'h-full w-full';
@endphp

@if ($product->image_path)
    @php
        $imageUrl = str_starts_with($product->image_path, 'demo/')
            || str_starts_with($product->image_path, 'demo-products/')
            ? asset($product->image_path)
            : (str_starts_with($product->image_path, 'http://') || str_starts_with($product->image_path, 'https://')
                ? $product->image_path
                : Storage::url($product->image_path));
    @endphp
    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy" decoding="async" {{ $attributes->merge(['class' => trim($fillClass.' object-contain')]) }}>
@else
    <div {{ $attributes->merge(['class' => trim('relative flex items-center justify-center overflow-hidden bg-surface-alt '.$fillClass)]) }}>
        <svg viewBox="0 0 200 170" class="relative h-[88%] w-auto max-w-[80%]" role="img" aria-label="Ilustrasi {{ $product->name }}">
            @unless ($compact)
                <circle cx="100" cy="80" r="58" fill="#2563EB" fill-opacity="0.08" />
                <circle cx="152" cy="38" r="14" fill="#FFFFFF" fill-opacity="0.6" />
                <circle cx="46" cy="128" r="8" fill="#FFFFFF" fill-opacity="0.5" />
            @endunless

            <ellipse cx="100" cy="157" rx="30" ry="4.5" fill="#0F172A" fill-opacity="0.16" />

            <rect x="69" y="12" width="62" height="138" rx="15" fill="{{ $body }}" />
            <rect x="69" y="12" width="62" height="138" rx="15" fill="none" stroke="{{ $edge }}" stroke-width="1.5" />
            <rect x="72.5" y="15.5" width="55" height="131" rx="12" fill="none" stroke="#FFFFFF" stroke-opacity="0.14" />

            <rect x="76" y="20" width="29" height="30" rx="8" fill="{{ $camera }}" />
            <circle cx="85" cy="29.5" r="5.8" fill="#12151B" stroke="#FFFFFF" stroke-opacity="0.18" />
            <circle cx="85" cy="29.5" r="3" fill="#2C3B4C" />
            <circle cx="83.7" cy="28.2" r="1.1" fill="#9DB3C8" fill-opacity="0.85" />
            <circle cx="96" cy="40.5" r="5.8" fill="#12151B" stroke="#FFFFFF" stroke-opacity="0.18" />
            <circle cx="96" cy="40.5" r="3" fill="#2C3B4C" />
            <circle cx="94.7" cy="39.2" r="1.1" fill="#9DB3C8" fill-opacity="0.85" />
            <circle cx="97" cy="27" r="2.4" fill="#F5EBD8" fill-opacity="0.85" />

            <rect x="131.5" y="50" width="2.5" height="20" rx="1.2" fill="{{ $edge }}" />
            <rect x="66" y="42" width="2.5" height="12" rx="1.2" fill="{{ $edge }}" />
            <rect x="66" y="59" width="2.5" height="20" rx="1.2" fill="{{ $edge }}" />

            <path d="M80 132c12 4 28 4 40 0" fill="none" stroke="#FFFFFF" stroke-opacity="0.12" stroke-linecap="round" />
        </svg>
    </div>
@endif
