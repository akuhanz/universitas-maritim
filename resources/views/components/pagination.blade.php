@props([
    'paginator',
])

@if ($paginator->hasPages())
    <div class="mt-gutter-xl pt-gutter-lg border-t border-outline-variant flex flex-col sm:flex-row items-center justify-between gap-gutter-md">
        <p class="font-label text-label-md text-on-surface-variant tabular-nums">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </p>

        <nav aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-center gap-gutter-xs sm:gap-gutter-sm">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-1 px-3 py-2 rounded-default border border-outline-variant bg-surface-container-low text-outline font-label text-label-md cursor-not-allowed">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_left</span>
                    <span>Sebelumnya</span>
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    class="inline-flex items-center gap-1 px-3 py-2 rounded-default border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-secondary hover:text-secondary transition-colors duration-state-change"
                >
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_left</span>
                    <span>Sebelumnya</span>
                </a>
            @endif

            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span
                        aria-current="page"
                        class="inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-default bg-primary text-on-primary font-label text-label-md tabular-nums"
                    >
                        {{ $page }}
                    </span>
                @else
                    <a
                        href="{{ $url }}"
                        class="inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-default border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-secondary hover:text-secondary transition-colors duration-state-change tabular-nums"
                    >
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    class="inline-flex items-center gap-1 px-3 py-2 rounded-default border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-secondary hover:text-secondary transition-colors duration-state-change"
                >
                    <span>Berikutnya</span>
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                </a>
            @else
                <span class="inline-flex items-center gap-1 px-3 py-2 rounded-default border border-outline-variant bg-surface-container-low text-outline font-label text-label-md cursor-not-allowed">
                    <span>Berikutnya</span>
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                </span>
            @endif
        </nav>
    </div>
@endif
