<x-layouts.public :title="$announcement->title . ' — Universitas Maritim Samudra Khatulistiwa'" active-menu="pengumuman">
    @php
        $paragraphs = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', $announcement->content) ?: [])));
    @endphp

    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb
                :items="[
                    ['label' => 'Beranda', 'url' => route('beranda')],
                    ['label' => 'Pengumuman', 'url' => route('pengumuman.index')],
                    ['label' => $announcement->title],
                ]"
                :back-url="route('pengumuman.index')"
                back-label="Kembali ke Daftar Pengumuman"
            />

            <article class="flex flex-col gap-gutter-xl mt-gutter-lg">
                <header class="flex flex-col gap-gutter-md pb-gutter-lg border-b border-outline-variant">
                    <div class="flex flex-wrap items-center gap-x-gutter-md gap-y-2">
                        <span class="font-label text-label-md text-on-surface-variant tabular-nums">Diterbitkan {{ \App\Support\PortalFormat::tanggal($announcement->published_at) }}</span>
                    </div>
                    <h1 class="font-display text-display-lg-mobile sm:text-headline-lg text-on-surface text-balance">
                        {{ $announcement->title }}
                    </h1>
                </header>

                <div class="flex flex-col gap-gutter-md max-w-prose">
                    @foreach ($paragraphs as $paragraph)
                        <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                            {{ $paragraph }}
                        </p>
                    @endforeach
                </div>

                <div class="bg-surface-container-low border border-outline-variant rounded-md p-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex items-start gap-gutter-md min-w-0">
                        <div class="w-10 h-10 rounded-default bg-primary-container text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">description</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <p class="font-title text-title-md text-on-surface">Pengumuman Resmi UMSK</p>
                            <p class="font-body text-body-md text-on-surface-variant">Informasi lengkap tersedia pada arsip pengumuman resmi universitas.</p>
                        </div>
                    </div>
                    <a
                        href="{{ route('pengumuman.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-default bg-primary text-on-primary font-label text-label-md hover:bg-on-primary-container transition-colors duration-state-change shrink-0 whitespace-nowrap"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                        <span>Lihat Arsip Pengumuman</span>
                    </a>
                </div>
            </article>
        </div>
    </section>
</x-layouts.public>
