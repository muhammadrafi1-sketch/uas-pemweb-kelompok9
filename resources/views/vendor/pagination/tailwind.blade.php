@if ($paginator->hasPages())
    @php
        $itemClass = 'inline-flex h-9 min-w-[2.25rem] items-center justify-center rounded-lg border border-line bg-surface px-3 text-[13px] font-medium text-ink-soft transition hover:border-ink/30 hover:text-ink focus:outline-none';
        $disabledClass = 'inline-flex h-9 cursor-not-allowed items-center gap-1 rounded-lg border border-line px-3 text-[13px] font-medium text-ink-faint/50';
    @endphp

    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col gap-4  sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[13px] text-ink-faint">
            Menampilkan
            @if ($paginator->firstItem())
                <span class="font-medium text-ink">{{ $paginator->firstItem() }}</span>
                &ndash;
                <span class="font-medium text-ink">{{ $paginator->lastItem() }}</span>
            @else
                {{ $paginator->count() }}
            @endif
            dari
            <span class="font-medium text-ink">{{ $paginator->total() }}</span>
            hasil
        </p>

        <div class="flex flex-wrap items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Halaman sebelumnya" class="{{ $disabledClass }}">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 6-6 6 6 6" /></svg>
                    <span class="hidden sm:inline">Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="{{ $itemClass }}">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 6-6 6 6 6" /></svg>
                    <span class="hidden sm:inline">Sebelumnya</span>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="inline-flex h-9 items-center px-1 text-[13px] text-ink-faint">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex h-9 min-w-[2.25rem] items-center justify-center rounded-lg bg-ink px-3 text-[13px] font-semibold text-paper">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}" class="{{ $itemClass }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="{{ $itemClass }}">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6" /></svg>
                </a>
            @else
                <span aria-disabled="true" aria-label="Halaman berikutnya" class="{{ $disabledClass }}">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6" /></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
