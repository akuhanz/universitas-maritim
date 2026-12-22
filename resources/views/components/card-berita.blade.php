@props([
    'article',
])

<a
    href="{{ route('berita.show', $article->slug) }}"
    class="group h-full flex flex-col bg-surface border border-outline-variant rounded-md overflow-hidden transition-colors duration-state-change hover:border-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary"
>
    @if ($article->image)
        <div class="aspect-video w-full overflow-hidden bg-surface-container">
            <img
                src="{{ \App\Support\PortalMedia::url($article->image) }}"
                alt="{{ $article->title }}"
                class="w-full h-full object-cover"
                loading="lazy"
            >
        </div>
    @endif
    <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface-variant tabular-nums">{{ \App\Support\PortalFormat::tanggal($article->published_at) }}</span>
            </div>
            <h2 class="font-title text-title-lg text-on-surface group-hover:text-secondary transition-colors duration-state-change text-balance">
                {{ $article->title }}
            </h2>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">
                {{ \Illuminate\Support\Str::limit($article->content, 140) }}
            </p>
        </div>
        <div class="pt-gutter-xs inline-flex items-center gap-gutter-xs font-label text-label-md text-primary group-hover:text-secondary transition-colors duration-state-change">
            <span>Baca Selengkapnya</span>
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
        </div>
    </div>
</a>
