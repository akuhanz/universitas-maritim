@props([
    'facility',
])

<article class="h-full flex flex-col bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="aspect-video w-full bg-surface-container overflow-hidden">
        <img
            src="{{ asset($facility['image']) }}"
            alt="{{ $facility['image_alt'] }}"
            class="w-full h-full object-cover"
            loading="lazy"
        >
    </div>
    <div class="p-gutter-lg flex-1 flex flex-col gap-gutter-sm">
        <header class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-secondary">{{ $facility['category'] }}</span>
            <h3 class="font-title text-title-lg text-on-surface">{{ $facility['name'] }}</h3>
        </header>
        <p class="font-body text-body-md text-on-surface-variant text-pretty">
            {{ $facility['description'] }}
        </p>
    </div>
</article>
