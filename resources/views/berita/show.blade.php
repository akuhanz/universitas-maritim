<x-layouts.public :title="$article->title . ' — Universitas Maritim Samudra Khatulistiwa'" active-menu="berita">
    @php
        $paragraphs = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', $article->content) ?: [])));
    @endphp

    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb
                :items="[
                    ['label' => 'Beranda', 'url' => route('beranda')],
                    ['label' => 'Berita', 'url' => route('berita.index')],
                    ['label' => $article->title],
                ]"
                :back-url="route('berita.index')"
                back-label="Kembali ke Daftar Berita"
            />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start mt-gutter-lg">
                <article class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
                    <header class="flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-x-gutter-md gap-y-2">
                            <span class="font-label text-label-md text-on-surface-variant tabular-nums">{{ \App\Support\PortalFormat::tanggal($article->published_at) }}</span>
                        </div>
                        <h1 class="font-display text-display-lg-mobile sm:text-headline-lg text-on-surface text-balance">
                            {{ $article->title }}
                        </h1>
                    </header>

                    @if ($article->image)
                        <figure class="flex flex-col gap-gutter-sm">
                            <div class="aspect-video w-full rounded-lg overflow-hidden bg-surface-container border border-outline-variant">
                                <img
                                    src="{{ \App\Support\PortalMedia::url($article->image) }}"
                                    alt="{{ $article->title }}"
                                    class="w-full h-full object-cover"
                                >
                            </div>
                        </figure>
                    @endif

                    <div class="flex flex-col gap-gutter-md max-w-prose">
                        @foreach ($paragraphs as $paragraph)
                            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                                {{ $paragraph }}
                            </p>
                        @endforeach
                    </div>
                </article>

                <aside class="lg:col-span-4 bg-surface-container-low border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md lg:sticky lg:top-24">
                    <h2 class="font-headline text-headline-sm text-on-surface pb-gutter-sm border-b border-outline-variant">
                        Berita Terkait
                    </h2>
                    <ul class="flex flex-col divide-y divide-outline-variant">
                        @foreach ($relatedNews as $item)
                            <li class="py-gutter-md first:pt-0 last:pb-0">
                                <a href="{{ route('berita.show', $item->slug) }}" class="group flex flex-col gap-gutter-xs">
                                    <span class="font-label text-label-md text-on-surface-variant tabular-nums">{{ \App\Support\PortalFormat::tanggal($item->published_at) }}</span>
                                    <h3 class="font-title text-title-md text-on-surface group-hover:text-secondary transition-colors duration-state-change text-pretty">
                                        {{ $item->title }}
                                    </h3>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
