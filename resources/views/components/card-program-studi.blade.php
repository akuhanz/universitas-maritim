@props([
    'program',
    'variant' => 'compact',
])

@if ($variant === 'catalog')
    <a
        href="{{ route('program-studi.show', $program->slug) }}"
        class="group h-full flex flex-col justify-between bg-surface border border-outline-variant rounded-md p-gutter-lg gap-gutter-lg transition-colors duration-state-change hover:border-secondary hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary"
    >
        <div class="flex flex-col gap-gutter-md">
            <span class="inline-flex items-center self-start px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">
                {{ $program->degree }}
            </span>
            <h2 class="font-title text-title-lg text-on-surface group-hover:text-secondary transition-colors duration-state-change">
                {{ $program->name }}
            </h2>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">
                {{ $program->description }}
            </p>
        </div>
        <div class="pt-gutter-md border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-md text-on-surface-variant">{{ $program->degree }}</span>
            <span class="inline-flex items-center gap-gutter-xs text-primary group-hover:text-secondary font-label text-label-md shrink-0">
                <span>Detail Prodi</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
            </span>
        </div>
    </a>
@else
    <a
        href="{{ route('program-studi.show', $program->slug) }}"
        class="group h-full flex flex-col justify-between bg-surface border border-outline-variant rounded-md p-gutter-lg gap-gutter-md transition-colors duration-state-change hover:border-secondary hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary"
    >
        <div class="flex flex-col gap-gutter-md">
            <header class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-secondary">{{ $program->degree }}</span>
                <h3 class="font-title text-title-lg text-on-surface group-hover:text-secondary transition-colors duration-state-change">
                    {{ $program->name }}
                </h3>
            </header>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">
                {{ $program->description }}
            </p>
        </div>
        <div class="pt-gutter-sm flex items-center gap-gutter-xs text-primary font-label text-label-md">
            <span>Detail Prodi</span>
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
        </div>
    </a>
@endif
