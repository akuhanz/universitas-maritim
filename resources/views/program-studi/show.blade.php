<x-layouts.public :title="$program['name'] . ' — Universitas Maritim Samudra Khatulistiwa'" active-menu="program-studi">
    @php
        $accreditationClass = str_contains($program['accreditation'], 'Unggul')
            ? 'bg-accent-container text-on-accent-container'
            : 'bg-surface-container text-on-surface-variant';
    @endphp

    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb
                :items="[
                    ['label' => 'Beranda', 'url' => route('beranda')],
                    ['label' => 'Program Studi', 'url' => route('program-studi.index')],
                    ['label' => $program['name']],
                ]"
                :back-url="route('program-studi.index')"
                back-label="Kembali ke Program Studi"
            />

            <header class="pb-gutter-lg border-b border-outline-variant flex flex-col gap-gutter-md max-w-3xl">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">
                        {{ $program['degree_label'] }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full font-label text-label-md {{ $accreditationClass }}">
                        {{ $program['accreditation'] }} BAN-PT
                    </span>
                </div>
                <h1 class="font-display text-display-lg-mobile sm:text-headline-lg text-on-surface text-balance">
                    {{ $program['name'] }}
                </h1>
                <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant text-pretty">
                    {{ $program['faculty'] }} — {{ $program['tagline'] }}
                </p>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start mt-gutter-xl">
                <div class="lg:col-span-8 flex flex-col gap-gutter-xl min-w-0">
                    <section class="flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-on-surface">Gambaran Umum Program</h2>
                        <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">
                            {{ $program['overview'] }}
                        </p>
                    </section>

                    <section class="flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-on-surface">Profil Lulusan &amp; Prospek Karier</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md items-stretch">
                            @foreach ($program['careers'] as $career)
                                <div class="bg-surface-container-low border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
                                    <div class="w-10 h-10 rounded-default bg-primary-container text-primary flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $career['icon'] }}</span>
                                    </div>
                                    <h3 class="font-title text-title-md text-on-surface">{{ $career['title'] }}</h3>
                                    <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $career['description'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-on-surface">Struktur Kurikulum Inti</h2>
                        <ul class="flex flex-col gap-gutter-sm">
                            @foreach ($program['curriculum'] as $semester)
                                <li class="bg-surface border border-outline-variant rounded-md p-gutter-md sm:p-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
                                    <div class="flex flex-col gap-gutter-xs min-w-0">
                                        <span class="font-label text-label-md text-secondary">{{ $semester['term'] }}</span>
                                        <span class="font-title text-title-md text-on-surface">{{ $semester['title'] }}</span>
                                    </div>
                                    <span class="font-label text-label-md text-on-surface-variant tabular-nums shrink-0">{{ $semester['credits'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    @if (! empty($relatedFacilities))
                        <section class="flex flex-col gap-gutter-md">
                            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                <h2 class="font-headline text-headline-sm text-on-surface">Fasilitas Praktikum Utama</h2>
                                <a href="{{ route('fasilitas.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-secondary hover:text-primary transition-colors duration-state-change">
                                    <span>Semua Fasilitas</span>
                                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md items-stretch">
                                @foreach ($relatedFacilities as $facility)
                                    <x-card-fasilitas :facility="$facility" :show-link="true" />
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>

                <aside class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-lg lg:sticky lg:top-24">
                    <h2 class="font-headline text-headline-sm text-on-surface pb-gutter-sm border-b border-outline-variant">
                        Ringkasan Akademik
                    </h2>
                    <dl class="flex flex-col divide-y divide-outline-variant">
                        <div class="py-gutter-sm first:pt-0 flex items-start justify-between gap-gutter-md">
                            <dt class="font-body text-body-md text-on-surface-variant">Gelar Lulusan</dt>
                            <dd class="font-label text-label-md text-on-surface text-right">{{ $program['graduate_title'] }}</dd>
                        </div>
                        <div class="py-gutter-sm flex items-start justify-between gap-gutter-md">
                            <dt class="font-body text-body-md text-on-surface-variant">Masa Studi</dt>
                            <dd class="font-label text-label-md text-on-surface text-right tabular-nums">{{ $program['duration'] }}</dd>
                        </div>
                        <div class="py-gutter-sm flex items-start justify-between gap-gutter-md">
                            <dt class="font-body text-body-md text-on-surface-variant">Daya Tampung 2027</dt>
                            <dd class="font-label text-label-md text-on-surface text-right tabular-nums">{{ $program['capacity'] }}</dd>
                        </div>
                        <div class="py-gutter-sm last:pb-0 flex items-start justify-between gap-gutter-md">
                            <dt class="font-body text-body-md text-on-surface-variant">Ketua Program Studi</dt>
                            <dd class="font-label text-label-md text-on-surface text-right">{{ $program['head_of_program'] }}</dd>
                        </div>
                    </dl>

                    <div class="flex flex-col gap-gutter-sm">
                        <a
                            href="{{ route('pengumuman.index') }}"
                            class="inline-flex items-center justify-center gap-gutter-xs w-full px-gutter-md py-3 rounded-default bg-primary text-on-primary font-label text-label-lg hover:bg-on-primary-container transition-colors duration-state-change"
                        >
                            <span>Jadwal Seleksi Taruna</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a
                            href="{{ route('pelatihan-bahari.index') }}"
                            class="inline-flex items-center justify-center w-full px-gutter-md py-3 rounded-default border border-outline-variant bg-surface text-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change"
                        >
                            Pelatihan Sertifikasi STCW
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
