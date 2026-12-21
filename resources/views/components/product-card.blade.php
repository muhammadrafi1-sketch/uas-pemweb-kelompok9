@props(['product'])

<a href="{{ route('products.show', $product) }}" class="group block">
    <div class="relative aspect-[4/3] overflow-hidden rounded-lg border border-line bg-surface-alt transition duration-300 group-hover:border-line-strong">
        <x-product-visual :product="$product" class="transition duration-500 group-hover:scale-[1.025]" />

        <span class="absolute left-3 top-3 rounded-full border border-line bg-paper/90 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.1em] text-ink-soft backdrop-blur-sm">
            {{ $product->conditionLabel() }}
        </span>
    </div>

    <div class="pt-3.5">
        <div class="flex items-center justify-between gap-3 text-[10.5px] font-medium uppercase tracking-[0.15em] text-ink-faint">
            <span class="truncate">{{ $product->category->name }}</span>
            <span class="shrink-0">{{ $product->storage }}</span>
        </div>

        <h3 class="mt-1.5 font-display text-[22px] leading-[1.1] text-ink decoration-accent/40 underline-offset-[5px] transition group-hover:underline">
            {{ $product->name }}
        </h3>

        <div class="mt-2.5 flex items-baseline justify-between gap-3">
            <p class="text-[14.5px] font-semibold tracking-[-0.01em] text-ink">
                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
            </p>
            <p class="shrink-0 text-xs text-ink-faint">Baterai {{ $product->battery_health }}%</p>
        </div>
    </div>
</a>
