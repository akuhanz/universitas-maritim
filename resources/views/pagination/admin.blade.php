<div class="px-gutter-lg py-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
    <p class="font-body text-body-md text-on-surface-variant tabular-nums">
        Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
    </p>

    <nav aria-label="Navigasi Halaman" class="flex flex-wrap items-center gap-gutter-sm">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" class="inline-flex items-center gap-1 px-gutter-md py-1.5 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md opacity-40 cursor-not-allowed">
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_left</span>
                <span>Sebelumnya</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1 px-gutter-md py-1.5 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_left</span>
                <span>Sebelumnya</span>
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="w-9 h-9 inline-flex items-center justify-center font-label text-label-md text-on-surface-variant">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="w-9 h-9 inline-flex items-center justify-center rounded bg-primary text-on-primary font-label text-label-md tabular-nums">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-9 h-9 inline-flex items-center justify-center rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:bg-surface-container-low tabular-nums">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1 px-gutter-md py-1.5 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:bg-surface-container-low">
                <span>Berikutnya</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
            </a>
        @else
            <span aria-disabled="true" class="inline-flex items-center gap-1 px-gutter-md py-1.5 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md opacity-40 cursor-not-allowed">
                <span>Berikutnya</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
            </span>
        @endif
    </nav>
</div>
