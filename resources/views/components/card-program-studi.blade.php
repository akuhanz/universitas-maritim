@props([
    'program',
])

<a
    href="{{ $program['href'] ?? '#program-studi' }}"
    class="group h-full flex flex-col justify-between bg-surface border border-outline-variant rounded-md p-gutter-lg gap-gutter-md transition-colors duration-state-change hover:border-secondary hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary"
>
    <div class="flex flex-col gap-gutter-md">
        <div class="w-11 h-11 rounded-default bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">{{ $program['icon'] }}</span>
        </div>
        <header class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-secondary">{{ $program['badge'] }}</span>
            <h3 class="font-title text-title-lg text-on-surface group-hover:text-secondary transition-colors duration-state-change">
                {{ $program['name'] }}
            </h3>
        </header>
        <p class="font-body text-body-md text-on-surface-variant text-pretty">
            {{ $program['description'] }}
        </p>
    </div>
    <div class="pt-gutter-sm flex items-center gap-gutter-xs text-primary font-label text-label-md">
        <span>Detail Kurikulum</span>
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
    </div>
</a>
