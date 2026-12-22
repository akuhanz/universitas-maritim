<x-layouts.public title="Beranda — Universitas Maritim Samudra Khatulistiwa" active-menu="beranda">
    <!-- Hero -->
    <section id="beranda" class="relative bg-primary overflow-hidden">
        <div class="relative min-h-[420px] lg:min-h-[540px] flex items-center">
            <img
                src="{{ asset('images/hero_kapal_latih.jpg') }}"
                alt="Kapal Latih Universitas Maritim Samudra Khatulistiwa berlayar di perairan laut biru"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-primary/90 via-primary/90 to-primary lg:bg-gradient-to-r lg:from-primary lg:via-primary/90 lg:to-primary/65"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl py-12 lg:py-section-lg w-full">
                <div class="max-w-2xl flex flex-col gap-gutter-md lg:gap-gutter-lg items-start">
                    <span class="inline-flex items-center gap-gutter-xs sm:gap-gutter-sm px-3 py-1 rounded-full bg-secondary text-on-secondary font-label text-label-sm sm:text-label-md">
                        <span class="material-symbols-outlined text-label-md sm:text-label-lg shrink-0" aria-hidden="true">verified</span>
                        <span>Terakreditasi Unggul &amp; Standar IMO STCW</span>
                    </span>

                    <h1 class="font-display text-display-lg-mobile sm:text-display-lg text-on-primary text-balance">
                        Mencetak Perwira &amp; Ahli Maritim Berdaya Saing Global
                    </h1>

                    <p class="font-body text-body-md sm:text-body-lg text-on-primary text-pretty max-w-xl">
                        Pendidikan vokasi dan akademik kemaritiman terpadu di garis khatulistiwa, didukung armada kapal latih modern serta sertifikasi pelayaran internasional.
                    </p>

                    <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs lg:pt-gutter-sm w-full sm:w-auto">
                        <a
                            href="{{ route('pelatihan-bahari.index') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-default bg-accent text-on-accent font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-accent-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                        >
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">sailing</span>
                            <span>Lihat Pelatihan Bahari</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sambutan Rektor -->
    <section class="py-12 lg:py-section-lg bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
                <div class="lg:col-span-4">
                    <div class="relative rounded-lg overflow-hidden border border-outline-variant bg-surface-container-low">
                        <img
                            src="{{ asset($rector['image']) }}"
                            alt="Potret {{ $rector['name'] }}, {{ $rector['role'] }}"
                            class="w-full aspect-[3/4] object-cover object-top"
                        >
                        <div class="p-gutter-md bg-primary text-on-primary">
                            <p class="font-title text-title-md text-on-primary">{{ $rector['name'] }}</p>
                            <p class="font-label text-label-md text-accent">{{ $rector['role'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8 flex flex-col gap-gutter-lg lg:pl-gutter-lg">
                    <div class="flex flex-col gap-gutter-sm">
                        <span class="font-label text-label-lg text-secondary">Sambutan Rektor</span>
                        <h2 class="font-headline text-headline-sm sm:text-headline-lg text-on-surface text-balance">
                            {{ $rector['headline'] }}
                        </h2>
                    </div>

                    <div class="flex flex-col gap-gutter-md max-w-prose">
                        @foreach ($rector['paragraphs'] as $paragraph)
                            <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant text-pretty">
                                {{ $paragraph }}
                            </p>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md sm:gap-gutter-lg pt-gutter-md border-t border-outline-variant">
                        @foreach ($rector['stats'] as $stat)
                            <div class="flex sm:flex-col items-center sm:items-start justify-between gap-gutter-xs">
                                <span class="font-headline text-title-lg sm:text-headline-md {{ $stat['color'] }} tabular-nums sm:order-1 order-2 shrink-0">{{ $stat['value'] }}</span>
                                <span class="font-body text-body-md text-on-surface-variant sm:order-2 order-1">{{ $stat['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi Institusi -->
    <section class="py-12 lg:py-section-lg bg-surface-container-low">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs sm:gap-gutter-sm max-w-2xl">
                <span class="font-label text-label-lg text-on-secondary-container">Arah Strategis</span>
                <h2 class="font-headline text-headline-sm sm:text-headline-lg text-on-surface text-balance">
                    Visi &amp; Misi Institusi
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
                <div class="lg:col-span-5 bg-primary text-on-primary rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-md">
                        <div class="w-11 h-11 lg:w-12 lg:h-12 rounded-default bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg lg:text-headline-sm" aria-hidden="true">explore</span>
                        </div>
                        <h3 class="font-headline text-title-lg lg:text-headline-sm text-accent">Visi Universitas</h3>
                        <p class="font-body text-body-md lg:text-body-lg text-on-primary text-pretty">
                            {{ $vision }}
                        </p>
                    </div>
                    <div class="pt-gutter-md border-t border-primary-container/20 flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md text-accent shrink-0" aria-hidden="true">compass_calibration</span>
                        <span class="font-label text-label-md text-primary-container">Berlandaskan Tri Dharma Perguruan Tinggi Maritim</span>
                    </div>
                </div>

                <div class="lg:col-span-7 bg-surface border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
                    <h3 class="font-headline text-title-lg lg:text-headline-sm text-on-surface">Misi Strategis</h3>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md lg:gap-gutter-lg">
                        @foreach ($missions as $mission)
                            <li class="flex items-start gap-gutter-sm lg:gap-gutter-md">
                                <div class="w-9 h-9 rounded-default bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $mission['icon'] }}</span>
                                </div>
                                <div class="flex flex-col gap-gutter-xs min-w-0">
                                    <h4 class="font-title text-title-md text-on-surface">{{ $mission['title'] }}</h4>
                                    <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $mission['description'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Studi Unggulan -->
    <section id="program-studi" class="py-12 lg:py-section-lg bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs sm:gap-gutter-sm">
                    <span class="font-label text-label-lg text-secondary">Akademik &amp; Vokasi</span>
                    <h2 class="font-headline text-headline-sm sm:text-headline-lg text-on-surface">Program Studi Unggulan</h2>
                </div>
                <a href="{{ route('program-studi.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-secondary hover:text-primary transition-colors duration-state-change">
                    <span>Lihat Semua Program</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($studyPrograms as $program)
                    <x-card-program-studi :program="$program" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- Pelatihan Bahari Terdekat -->
    <section id="pelatihan-bahari" class="py-12 lg:py-section-lg bg-surface-container-low">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs sm:gap-gutter-sm">
                    <span class="font-label text-label-lg text-on-secondary-container">Diklat &amp; Sertifikasi Kepelautan</span>
                    <h2 class="font-headline text-headline-sm sm:text-headline-lg text-on-surface">Pelatihan Bahari Terdekat</h2>
                </div>
                <a href="{{ route('jadwal-kapal.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-on-secondary-container hover:text-primary transition-colors duration-state-change">
                    <span>Lihat Jadwal Lengkap</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($maritimeCourses as $course)
                    <x-card-pelatihan :course="$course" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- Berita Terbaru & Daftar Pengumuman -->
    <section id="berita" class="py-12 lg:py-section-lg bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <!-- Berita Terbaru -->
                <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                    <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-lg text-secondary">Kabar Kampus</span>
                            <h2 class="font-headline text-headline-sm sm:text-headline-lg text-on-surface">Berita Terbaru</h2>
                        </div>
                        <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-secondary hover:text-primary transition-colors duration-state-change">
                            <span>Semua Berita</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>

                    <a
                        href="{{ route('berita.show', $featuredNews['slug']) }}"
                        class="group flex flex-col bg-surface border border-outline-variant rounded-md overflow-hidden transition-colors duration-state-change hover:border-secondary"
                    >
                        <div class="aspect-video w-full overflow-hidden bg-surface-container">
                            <img
                                src="{{ asset($featuredNews['image']) }}"
                                alt="{{ $featuredNews['image_alt'] }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                        <div class="p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-sm">
                            <div class="flex flex-wrap items-center gap-x-gutter-md gap-y-1">
                                <span class="font-label text-label-md text-secondary">{{ $featuredNews['category'] }}</span>
                                <span class="font-label text-label-md text-on-surface-variant tabular-nums">{{ $featuredNews['published_at'] }}</span>
                            </div>
                            <h3 class="font-headline text-title-lg sm:text-headline-sm text-on-surface group-hover:text-secondary transition-colors duration-state-change text-balance">
                                {{ $featuredNews['title'] }}
                            </h3>
                            <p class="font-body text-body-md text-on-surface-variant text-pretty">
                                {{ $featuredNews['excerpt'] }}
                            </p>
                        </div>
                    </a>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md items-stretch">
                        @foreach ($secondaryNews as $newsItem)
                            <a
                                href="{{ route('berita.show', $newsItem['slug']) }}"
                                class="group h-full flex flex-col justify-between gap-gutter-xs p-gutter-md rounded-md border border-outline-variant bg-surface hover:bg-surface-container-low hover:border-secondary transition-colors duration-state-change"
                            >
                                <span class="font-label text-label-md text-on-surface-variant tabular-nums">{{ $newsItem['published_at'] }}</span>
                                <h4 class="font-title text-title-md text-on-surface group-hover:text-secondary transition-colors duration-state-change text-pretty">
                                    {{ $newsItem['title'] }}
                                </h4>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Daftar Pengumuman -->
                <div id="pengumuman" class="lg:col-span-5 bg-surface-container-low border border-outline-variant rounded-md p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
                    <div class="flex items-center justify-between gap-gutter-md pb-gutter-md border-b border-outline-variant">
                        <div class="flex items-center gap-gutter-sm min-w-0">
                            <span class="material-symbols-outlined text-headline-sm text-primary shrink-0" aria-hidden="true">campaign</span>
                            <h2 class="font-headline text-title-lg sm:text-headline-sm text-on-surface truncate">Daftar Pengumuman</h2>
                        </div>
                        <span class="inline-flex items-center justify-center min-w-6 h-6 px-2 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm tabular-nums shrink-0">
                            {{ count($announcements) }}
                        </span>
                    </div>

                    <ul class="flex flex-col divide-y divide-outline-variant">
                        @foreach ($announcements as $announcement)
                            <li class="py-gutter-md first:pt-0 last:pb-0">
                                <a href="{{ route('pengumuman.show', $announcement['slug']) }}" class="group flex flex-col gap-gutter-xs">
                                    <div class="flex items-center gap-gutter-sm">
                                        @if ($announcement['is_new'])
                                            <span class="inline-block w-2 h-2 rounded-full bg-secondary shrink-0" aria-hidden="true"></span>
                                            <span class="font-label text-label-md text-on-secondary-container tabular-nums">{{ $announcement['published_at'] }}</span>
                                        @else
                                            <span class="font-label text-label-md text-on-surface-variant tabular-nums">{{ $announcement['published_at'] }}</span>
                                        @endif
                                    </div>
                                    <h3 class="font-title text-title-md text-on-surface group-hover:text-secondary transition-colors duration-state-change text-pretty">
                                        {{ $announcement['title'] }}
                                    </h3>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <a
                        href="{{ route('pengumuman.index') }}"
                        class="inline-flex items-center justify-center w-full py-2.5 px-gutter-md rounded-default border border-outline-variant bg-surface text-on-surface font-label text-label-lg hover:bg-primary hover:text-on-primary transition-colors duration-state-change"
                    >
                        Arsip Pengumuman
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Kampus Maritim -->
    <section id="fasilitas" class="py-12 lg:py-section-lg bg-surface-container-low">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs sm:gap-gutter-sm">
                    <span class="font-label text-label-lg text-on-secondary-container">Sarana Praktik &amp; Riset</span>
                    <h2 class="font-headline text-headline-sm sm:text-headline-lg text-on-surface">Fasilitas Kampus Maritim</h2>
                </div>
                <a href="{{ route('fasilitas.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-on-secondary-container hover:text-primary transition-colors duration-state-change">
                    <span>Jelajahi Semua Fasilitas</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    <x-card-fasilitas :facility="$facility" />
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
