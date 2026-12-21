@props(['product'])

<a href="{{ route('products.show', $product) }}" class="group flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-gray-800 dark:bg-gray-900">
    <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900">
        @if ($product->image_path)
            <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center">
                <div class="text-center">
                    <p class="text-4xl font-black tracking-tight text-gray-400 dark:text-gray-600">iPhone</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-widest text-gray-400 dark:text-gray-500">{{ $product->storage }}</p>
                </div>
            </div>
        @endif

        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-gray-700 shadow-sm dark:bg-gray-900/90 dark:text-gray-200">
            {{ $product->conditionLabel() }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-4">
        <p class="text-xs font-medium uppercase tracking-wide text-indigo-600 dark:text-indigo-400">{{ $product->category->name }}</p>
        <h3 class="mt-1 line-clamp-2 font-semibold text-gray-900 dark:text-white">{{ $product->name }}</h3>

        <div class="mt-2 flex flex-wrap gap-2 text-xs text-gray-500 dark:text-gray-400">
            <span>{{ $product->storage }}</span>
            <span>&middot;</span>
            <span>{{ $product->color }}</span>
            <span>&middot;</span>
            <span>Baterai {{ $product->battery_health }}%</span>
        </div>

        <div class="mt-auto flex items-end justify-between gap-2 pt-4">
            <div class="shrink-0">
                <p class="text-xs text-gray-500 dark:text-gray-400">Harga</p>
                <p class="whitespace-nowrap text-lg font-bold text-gray-900 dark:text-white">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
            </div>
            <span class="mb-0.5 hidden max-w-[55%] min-w-0 truncate rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 sm:inline-block dark:bg-indigo-900/40 dark:text-indigo-300" title="Dikelola oleh {{ $product->seller->name }}">
                {{ $product->seller->name }}
            </span>
        </div>
    </div>
</a>
