@props(['product'])

<a href="{{ route('products.show', $product) }}" class="group flex h-full flex-col">
    <div class="relative overflow-hidden tile-image">
        <div class="aspect-square w-full p-5 sm:p-6">
            <x-product-visual :product="$product" class="transition-transform duration-300 ease-out group-hover:scale-[1.04]" />
        </div>

        <span class="absolute left-3 top-3 rounded-md bg-black/5 px-1.5 py-0.5 text-[10.5px] font-medium text-ink-soft">
            {{ $product->conditionLabel() }}
        </span>

        @unless ($product->isAvailable())
            <span class="absolute right-3 top-3 rounded-md bg-black/75 px-1.5 py-0.5 text-[10.5px] font-medium text-white">
                {{ $product->statusLabel() }}
            </span>
        @endunless
    </div>

    <div class="flex flex-1 flex-col pt-3.5">
        <h3 class="text-[14px] font-medium leading-snug tracking-tight text-ink group-hover:underline group-hover:decoration-line-strong group-hover:underline-offset-4">{{ $product->name }}</h3>
        <p class="mt-1 text-[11.5px] text-ink-faint">
            {{ $product->color }} &middot; Baterai {{ $product->battery_health }}%
        </p>

        <p class="mt-auto pt-3 text-[15px] font-semibold tracking-tight text-ink">
            Rp {{ number_format((float) $product->price, 0, ',', '.') }}
        </p>
    </div>
</a>
