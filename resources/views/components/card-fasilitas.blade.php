@props([
    'facility',
    'showLink' => false,
])

<a
    href="{{ route('fasilitas.show', $facility['slug']) }}"
    class="group h-full flex flex-col bg-surface border border-outline-variant rounded-md overflow-hidden transition-colors duration-state-change hover:border-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary"
>
    <div class="aspect-video w-full bg-surface-container overflow-hidden">
        <img
            src="{{ asset($facility['image']) }}"
            alt="{{ $facility['image_alt'] }}"
            class="w-full h-full object-cover"
            loading="lazy"
        >
    </div>
    <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-secondary">{{ $facility['category'] }}</span>
            <h3 class="font-title text-title-lg text-on-surface group-hover:text-secondary transition-colors duration-state-change">
                {{ $facility['name'] }}
            </h3>
            <p class="font-body text-body-md text-on-surface-variant text-pretty pt-gutter-xs">
                {{ $facility['description'] }}
            </p>
        </div>

        @if ($showLink)
            <div class="pt-gutter-sm inline-flex items-center gap-gutter-xs font-label text-label-md text-primary group-hover:text-secondary transition-colors duration-state-change">
                <span>Lihat Spesifikasi</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
            </div>
        @endif
    </div>
</a>
