<x-layouts.public :title="$announcement['title'] . ' — Universitas Maritim Samudra Khatulistiwa'" active-menu="pengumuman">
    @php
        $badgeClass = match ($announcement['badge_variant'] ?? 'navy') {
            'teal' => 'bg-secondary-container text-on-secondary-container',
            'gold' => 'bg-accent-container text-on-accent-container',
            default => 'bg-primary-container text-on-primary-container',
        };
    @endphp

    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb
                :items="[
                    ['label' => 'Beranda', 'url' => route('beranda')],
                    ['label' => 'Pengumuman', 'url' => route('pengumuman.index')],
                    ['label' => $announcement['title']],
                ]"
                :back-url="route('pengumuman.index')"
                back-label="Kembali ke Daftar Pengumuman"
            />

            <article class="flex flex-col gap-gutter-xl mt-gutter-lg">
                <header class="flex flex-col gap-gutter-md pb-gutter-lg border-b border-outline-variant">
                    <div class="flex flex-wrap items-center gap-x-gutter-md gap-y-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full font-label text-label-md {{ $badgeClass }}">
                            {{ $announcement['category'] }}
                        </span>
                        <span class="font-label text-label-md text-on-surface-variant tabular-nums">Nomor: {{ $announcement['number'] }}</span>
                        <span class="font-label text-label-md text-on-surface-variant tabular-nums">Diterbitkan {{ $announcement['published_at'] }}</span>
                    </div>
                    <h1 class="font-display text-display-lg-mobile sm:text-headline-lg text-on-surface text-balance">
                        {{ $announcement['title'] }}
                    </h1>
                </header>

                <div class="flex flex-col gap-gutter-md max-w-prose">
                    @foreach ($announcement['paragraphs'] as $paragraph)
                        <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                            {{ $paragraph }}
                        </p>
                    @endforeach
                </div>

                @if (! empty($announcement['schedule_rows']))
                    <div class="border border-outline-variant rounded-md overflow-hidden bg-surface">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[560px]">
                                <thead class="bg-surface-container-low border-b border-outline-variant">
                                    <tr>
                                        <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface">Tahapan</th>
                                        <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface">Jadwal Pelaksanaan</th>
                                        <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    @foreach ($announcement['schedule_rows'] as $row)
                                        <tr>
                                            <td class="px-gutter-lg py-gutter-md font-title text-title-md text-on-surface">{{ $row['stage'] }}</td>
                                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant tabular-nums whitespace-nowrap">{{ $row['date'] }}</td>
                                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $row['note'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <div class="bg-surface-container-low border border-outline-variant rounded-md p-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex items-start gap-gutter-md min-w-0">
                        <div class="w-10 h-10 rounded-default bg-primary-container text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">description</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <p class="font-title text-title-md text-on-surface">{{ $announcement['document_title'] }}</p>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $announcement['document_desc'] }}</p>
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
