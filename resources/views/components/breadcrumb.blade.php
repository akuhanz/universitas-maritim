@props([
    'items' => [],
    'backUrl' => null,
    'backLabel' => null,
])

<div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-md">
    <nav aria-label="Breadcrumb" class="min-w-0">
        <ol class="flex flex-wrap items-center gap-gutter-xs font-label text-label-md text-on-surface-variant">
            @foreach ($items as $item)
                @if (! $loop->last && ! empty($item['url']))
                    <li>
                        <a href="{{ $item['url'] }}" class="hover:text-primary transition-colors duration-state-change">
                            {{ $item['label'] }}
                        </a>
                    </li>
                    <li aria-hidden="true" class="text-outline">
                        <span class="material-symbols-outlined text-body-md">chevron_right</span>
                    </li>
                @else
                    <li aria-current="page" class="text-on-surface font-semibold truncate max-w-[260px] sm:max-w-md">
                        {{ $item['label'] }}
                    </li>
                @endif
            @endforeach
        </ol>
    </nav>

    @if ($backUrl && $backLabel)
        <a
            href="{{ $backUrl }}"
            class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary hover:text-secondary transition-colors duration-state-change shrink-0"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>{{ $backLabel }}</span>
        </a>
    @endif
</div>
