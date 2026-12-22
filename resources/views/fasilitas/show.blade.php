<x-layouts.public :title="$facility['name'] . ' — Universitas Maritim Samudra Khatulistiwa'" active-menu="fasilitas">
    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb
                :items="[
                    ['label' => 'Beranda', 'url' => route('beranda')],
                    ['label' => 'Fasilitas', 'url' => route('fasilitas.index')],
                    ['label' => $facility['name']],
                ]"
                :back-url="route('fasilitas.index')"
                back-label="Kembali ke Daftar Fasilitas"
            />

            <header class="pb-gutter-lg border-b border-outline-variant flex flex-col gap-gutter-md max-w-3xl">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">
                        {{ $facility['category'] }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-accent-container text-on-accent-container font-label text-label-md">
                        {{ $facility['standard_badge'] }}
                    </span>
                </div>
                <h1 class="font-display text-display-lg-mobile sm:text-headline-lg text-on-surface text-balance">
                    {{ $facility['name'] }}
                </h1>
                <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant text-pretty">
                    {{ $facility['tagline'] }}
                </p>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start mt-gutter-xl">
                <div class="lg:col-span-8 flex flex-col gap-gutter-xl min-w-0">
                    <div class="aspect-video w-full rounded-lg overflow-hidden bg-surface-container border border-outline-variant">
                        <img
                            src="{{ asset($facility['image']) }}"
                            alt="{{ $facility['image_alt'] }}"
                            class="w-full h-full object-cover"
                        >
                    </div>

                    <section class="flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-on-surface">Deskripsi &amp; Fungsi Pelatihan</h2>
                        <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">
                            {{ $facility['details'] }}
                        </p>
                    </section>

                    <section class="flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-on-surface">Perangkat &amp; Kemampuan Utama</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md items-stretch">
                            @foreach ($facility['capabilities'] as $capability)
                                <div class="bg-surface-container-low border border-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
                                    <div class="w-10 h-10 rounded-default bg-primary-container text-primary flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $capability['icon'] }}</span>
                                    </div>
                                    <div class="flex flex-col gap-gutter-xs min-w-0">
                                        <h3 class="font-title text-title-md text-on-surface">{{ $capability['title'] }}</h3>
                                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $capability['description'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    @if ($relatedProgram || $relatedCourse)
                        <section class="flex flex-col gap-gutter-md">
                            <h2 class="font-headline text-headline-sm text-on-surface">Digunakan Pada Program &amp; Diklat</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md items-stretch">
                                @if ($relatedProgram)
                                    <a
                                        href="{{ route('program-studi.show', $relatedProgram['slug']) }}"
                                        class="group flex items-center justify-between gap-gutter-md p-gutter-lg rounded-md border border-outline-variant bg-surface hover:border-secondary hover:bg-surface-container-low transition-colors duration-state-change"
                                    >
                                        <div class="flex flex-col gap-gutter-xs min-w-0">
                                            <span class="font-label text-label-md text-secondary">Program Studi {{ $relatedProgram['degree'] }}</span>
                                            <span class="font-title text-title-md text-on-surface group-hover:text-secondary">{{ $relatedProgram['name'] }}</span>
                                        </div>
                                        <span class="material-symbols-outlined text-title-lg text-on-surface-variant group-hover:text-secondary shrink-0" aria-hidden="true">arrow_forward</span>
                                    </a>
                                @endif
                                @if ($relatedCourse)
                                    <a
                                        href="{{ route('pelatihan-bahari.show', $relatedCourse['slug']) }}"
                                        class="group flex items-center justify-between gap-gutter-md p-gutter-lg rounded-md border border-outline-variant bg-surface hover:border-secondary hover:bg-surface-container-low transition-colors duration-state-change"
                                    >
                                        <div class="flex flex-col gap-gutter-xs min-w-0">
                                            <span class="font-label text-label-md text-secondary">Pelatihan Bahari</span>
                                            <span class="font-title text-title-md text-on-surface group-hover:text-secondary">{{ $relatedCourse['title'] }}</span>
                                        </div>
                                        <span class="material-symbols-outlined text-title-lg text-on-surface-variant group-hover:text-secondary shrink-0" aria-hidden="true">arrow_forward</span>
                                    </a>
                                @endif
                            </div>
                        </section>
                    @endif
                </div>

                <aside class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-lg lg:sticky lg:top-24">
                    <h2 class="font-headline text-headline-sm text-on-surface pb-gutter-sm border-b border-outline-variant">
                        Informasi Teknis Fasilitas
                    </h2>
                    <dl class="flex flex-col divide-y divide-outline-variant">
                        <div class="py-gutter-sm first:pt-0 flex items-start justify-between gap-gutter-md">
                            <dt class="font-body text-body-md text-on-surface-variant">Lokasi Gedung</dt>
                            <dd class="font-label text-label-md text-on-surface text-right">{{ $facility['location'] }}</dd>
                        </div>
                        <div class="py-gutter-sm flex items-start justify-between gap-gutter-md">
                            <dt class="font-body text-body-md text-on-surface-variant">Kapasitas Sesi</dt>
                            <dd class="font-label text-label-md text-on-surface text-right tabular-nums">{{ $facility['capacity'] }}</dd>
                        </div>
                        <div class="py-gutter-sm flex items-start justify-between gap-gutter-md">
                            <dt class="font-body text-body-md text-on-surface-variant">Jam Operasional</dt>
                            <dd class="font-label text-label-md text-on-surface text-right tabular-nums">{{ $facility['hours'] }}</dd>
                        </div>
                        <div class="py-gutter-sm last:pb-0 flex items-start justify-between gap-gutter-md">
                            <dt class="font-body text-body-md text-on-surface-variant">Sertifikasi</dt>
                            <dd class="font-label text-label-md text-on-surface text-right">{{ $facility['certification'] }}</dd>
                        </div>
                    </dl>

                    <div class="flex flex-col gap-gutter-sm">
                        <a
                            href="{{ $relatedCourse ? route('pelatihan-bahari.show', $relatedCourse['slug']) : route('pelatihan-bahari.index') }}"
                            class="inline-flex items-center justify-center gap-gutter-xs w-full px-gutter-md py-3 rounded-default bg-primary text-on-primary font-label text-label-lg hover:bg-on-primary-container transition-colors duration-state-change"
                        >
                            <span>Lihat Pelatihan Terkait</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a
                            href="{{ route('fasilitas.index') }}"
                            class="inline-flex items-center justify-center w-full px-gutter-md py-3 rounded-default border border-outline-variant bg-surface text-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change"
                        >
                            Kembali ke Daftar Fasilitas
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
