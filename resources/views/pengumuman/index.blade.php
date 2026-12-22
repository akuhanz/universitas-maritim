<x-layouts.public title="Pengumuman — Universitas Maritim Samudra Khatulistiwa" active-menu="pengumuman">
    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('beranda')],
                ['label' => 'Pengumuman Resmi'],
            ]" />

            <x-page-header
                title="Daftar Pengumuman Resmi"
                description="Edaran akademik, jadwal seleksi taruna baru, informasi diklat kepelautan, dan pemberitahuan administrasi kampus."
                :badge="$totalActive . ' Pengumuman Aktif'"
                badge-icon="campaign"
                badge-variant="teal"
            />

            <div class="mt-gutter-xl flex flex-col gap-gutter-md">
                @foreach ($announcements as $announcement)
                    @php
                        $badgeClass = match ($announcement['badge_variant'] ?? 'navy') {
                            'teal' => 'bg-secondary-container text-on-secondary-container',
                            'gold' => 'bg-accent-container text-on-accent-container',
                            default => 'bg-primary-container text-on-primary-container',
                        };
                    @endphp
                    <a
                        href="{{ route('pengumuman.show', $announcement['slug']) }}"
                        class="group flex items-center justify-between gap-gutter-lg bg-surface border border-outline-variant rounded-md p-gutter-lg transition-colors duration-state-change hover:border-secondary hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary"
                    >
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <div class="flex flex-wrap items-center gap-gutter-sm">
                                <span class="inline-flex items-center px-3 py-1 rounded-full font-label text-label-md {{ $badgeClass }}">
                                    {{ $announcement['category'] }}
                                </span>
                                <span class="font-label text-label-md text-on-surface-variant tabular-nums">{{ $announcement['published_at'] }}</span>
                            </div>
                            <h2 class="font-title text-title-lg text-on-surface group-hover:text-secondary transition-colors duration-state-change text-pretty mt-gutter-xs">
                                {{ $announcement['title'] }}
                            </h2>
                            <p class="font-body text-body-md text-on-surface-variant text-pretty">
                                {{ $announcement['summary'] }}
                            </p>
                        </div>
                        <span class="material-symbols-outlined text-headline-sm text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change shrink-0" aria-hidden="true">arrow_forward</span>
                    </a>
                @endforeach
            </div>

            <x-pagination :paginator="$announcements" />
        </div>
    </section>
</x-layouts.public>
