<x-layouts.public :title="$course['title'] . ' — Universitas Maritim Samudra Khatulistiwa'" active-menu="pelatihan-bahari">
    @php
        $badgeClass = ($course['badge_variant'] ?? 'teal') === 'gold'
            ? 'bg-accent-container text-on-accent-container'
            : 'bg-secondary-container text-on-secondary-container';
        $quotaFilled = $course['quota_filled'] ?? 0;
        $quotaTotal = max(1, $course['quota']);
        $quotaPercent = min(100, (int) round(($quotaFilled / $quotaTotal) * 100));
    @endphp

    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb
                :items="[
                    ['label' => 'Beranda', 'url' => route('beranda')],
                    ['label' => 'Pelatihan Bahari', 'url' => route('pelatihan-bahari.index')],
                    ['label' => $course['title']],
                ]"
                :back-url="route('pelatihan-bahari.index')"
                back-label="Kembali ke Katalog"
            />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start mt-gutter-lg">
                <div class="lg:col-span-8 flex flex-col gap-gutter-xl min-w-0">
                    <div class="aspect-video w-full rounded-lg overflow-hidden bg-surface-container border border-outline-variant">
                        <img
                            src="{{ asset($course['image']) }}"
                            alt="{{ $course['image_alt'] }}"
                            class="w-full h-full object-cover"
                        >
                    </div>

                    <div class="flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="inline-flex items-center px-3 py-1 rounded-full font-label text-label-md {{ $badgeClass }}">
                                {{ $course['category'] }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-accent-container text-on-accent-container font-label text-label-md">
                                {{ $course['certification_badge'] }}
                            </span>
                        </div>
                        <h1 class="font-display text-display-lg-mobile sm:text-headline-lg text-on-surface text-balance">
                            {{ $course['title'] }}
                        </h1>
                        <div class="flex flex-col gap-gutter-md max-w-prose">
                            @foreach ($course['full_description'] as $paragraph)
                                <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                                    {{ $paragraph }}
                                </p>
                            @endforeach
                        </div>
                    </div>

                    <section id="materi-pelatihan" class="flex flex-col gap-gutter-md scroll-mt-24">
                        <h2 class="font-headline text-headline-sm text-on-surface">Materi &amp; Modul Pelatihan</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md items-stretch">
                            @foreach ($course['modules'] as $module)
                                <div class="bg-surface-container-low border border-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
                                    <div class="w-10 h-10 rounded-default bg-primary-container text-primary flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $module['icon'] }}</span>
                                    </div>
                                    <div class="flex flex-col gap-gutter-xs min-w-0">
                                        <h3 class="font-title text-title-md text-on-surface">{{ $module['title'] }}</h3>
                                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $module['description'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-sm text-on-surface">Persyaratan Peserta</h2>
                        <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-gutter-xl gap-y-gutter-md bg-surface border border-outline-variant rounded-md p-gutter-lg">
                            @foreach ($course['requirements'] as $req)
                                <li class="flex items-start gap-gutter-sm font-body text-body-md text-on-surface-variant">
                                    <span class="material-symbols-outlined text-title-md text-secondary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                    <span>{{ $req }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <section class="flex flex-col gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <h2 class="font-headline text-headline-sm text-on-surface">Jadwal Kapal Terkait</h2>
                            <p class="font-body text-body-md text-on-surface-variant">
                                Sesi praktik berlayar dan latihan evakuasi laut menggunakan armada kapal latih universitas.
                            </p>
                        </div>

                        @if (empty($relatedSchedules))
                            <div class="bg-surface-container-low border border-outline-variant rounded-md p-gutter-lg">
                                <p class="font-body text-body-md text-on-surface-variant">
                                    Pelatihan ini dilaksanakan di fasilitas simulator atau laboratorium kampus. Lihat seluruh agenda armada di halaman <a href="{{ route('jadwal-kapal.index') }}" class="font-label text-secondary hover:text-primary underline">Jadwal Kapal Latih</a>.
                                </p>
                            </div>
                        @else
                            <div class="border border-outline-variant rounded-md overflow-hidden bg-surface">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse min-w-[600px]">
                                        <thead class="bg-surface-container-low border-b border-outline-variant">
                                            <tr>
                                                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Kapal Latih</th>
                                                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Sesi &amp; Rute Praktik</th>
                                                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Tanggal &amp; Waktu</th>
                                                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-outline-variant">
                                            @foreach ($relatedSchedules as $schedule)
                                                <tr>
                                                    <td class="px-gutter-md py-gutter-md font-title text-title-md text-on-surface">
                                                        <div class="flex items-center gap-gutter-sm">
                                                            <span class="material-symbols-outlined text-title-lg text-primary shrink-0" aria-hidden="true">{{ $schedule['ship_icon'] }}</span>
                                                            <span>{{ $schedule['ship_name'] }}</span>
                                                        </div>
                                                    </td>
                                                    <td class="px-gutter-md py-gutter-md font-body text-body-md text-on-surface-variant">{{ $schedule['session_note'] }}</td>
                                                    <td class="px-gutter-md py-gutter-md font-body text-body-md text-on-surface-variant tabular-nums">
                                                        <div class="font-label text-label-md text-on-surface">{{ $schedule['start_label'] }}</div>
                                                        <div class="text-label-sm">{{ $schedule['time_label'] }}</div>
                                                    </td>
                                                    <td class="px-gutter-md py-gutter-md">
                                                        <x-status-badge :status="$schedule['status']" />
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </section>
                </div>

                <aside class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-lg lg:sticky lg:top-24">
                    <div class="flex flex-col gap-1 pb-gutter-sm border-b border-outline-variant">
                        <span class="font-label text-label-md text-on-surface-variant">Ringkasan Pelatihan</span>
                        <h2 class="font-headline text-headline-sm text-on-surface">Informasi Diklat</h2>
                    </div>

                    <dl class="flex flex-col divide-y divide-outline-variant">
                        <div class="py-gutter-sm first:pt-0 flex items-center justify-between gap-gutter-md">
                            <dt class="inline-flex items-center gap-gutter-xs font-body text-body-md text-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">schedule</span>
                                <span>Durasi</span>
                            </dt>
                            <dd class="font-label text-label-md text-on-surface tabular-nums">{{ $course['duration_days'] }} Hari ({{ $course['duration_hours'] }})</dd>
                        </div>
                        <div class="py-gutter-sm flex items-center justify-between gap-gutter-md">
                            <dt class="inline-flex items-center gap-gutter-xs font-body text-body-md text-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_today</span>
                                <span>Pelaksanaan</span>
                            </dt>
                            <dd class="font-label text-label-md text-on-surface tabular-nums">{{ $course['schedule_label'] }}</dd>
                        </div>
                        <div class="py-gutter-sm flex items-center justify-between gap-gutter-md">
                            <dt class="inline-flex items-center gap-gutter-xs font-body text-body-md text-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                                <span>Lokasi</span>
                            </dt>
                            <dd class="font-label text-label-md text-on-surface text-right">{{ $course['location'] }}</dd>
                        </div>
                        <div class="py-gutter-sm last:pb-0 flex items-center justify-between gap-gutter-md">
                            <dt class="inline-flex items-center gap-gutter-xs font-body text-body-md text-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified</span>
                                <span>Sertifikasi</span>
                            </dt>
                            <dd class="font-label text-label-md text-on-surface text-right">{{ $course['certification'] }}</dd>
                        </div>
                    </dl>

                    <div class="bg-surface-container-low border border-outline-variant rounded-default p-gutter-md flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-body text-body-md text-on-surface-variant">Kuota Terisi</span>
                            <span class="font-label text-label-md text-on-surface tabular-nums">{{ $quotaFilled }} / {{ $course['quota'] }} Peserta</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
                            <div class="h-full rounded-full bg-secondary" style="width: {{ $quotaPercent }}%"></div>
                        </div>
                        <p class="font-body text-body-md text-on-surface-variant">
                            Untuk informasi pendaftaran luring dan verifikasi berkas, hubungi loket Pusat Diklat Bahari.
                        </p>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        <a
                            href="{{ route('jadwal-kapal.index') }}"
                            class="inline-flex items-center justify-center gap-gutter-xs w-full px-gutter-md py-3 rounded-default bg-primary text-on-primary font-label text-label-lg hover:bg-on-primary-container transition-colors duration-state-change"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">directions_boat</span>
                            <span>Lihat Jadwal Kapal Latih</span>
                        </a>
                        <a
                            href="#materi-pelatihan"
                            class="inline-flex items-center justify-center gap-gutter-xs w-full px-gutter-md py-3 rounded-default border border-outline-variant bg-surface text-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                            <span>Lihat Silabus Pelatihan</span>
                        </a>
                    </div>

                    <p class="inline-flex items-center gap-gutter-xs font-body text-body-md text-on-surface-variant pt-gutter-sm border-t border-outline-variant">
                        <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">call</span>
                        <span>Layanan Diklat: (0561) 742-890</span>
                    </p>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
