<x-layouts.public :title="$course->title . ' — Universitas Maritim Samudra Khatulistiwa'" active-menu="pelatihan-bahari">
    @php
        $requirements = array_values(array_filter(array_map('trim', explode("\n", $course->requirements))));
    @endphp

    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb
                :items="[
                    ['label' => 'Beranda', 'url' => route('beranda')],
                    ['label' => 'Pelatihan Bahari', 'url' => route('pelatihan-bahari.index')],
                    ['label' => $course->title],
                ]"
                :back-url="route('pelatihan-bahari.index')"
                back-label="Kembali ke Katalog"
            />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start mt-gutter-lg">
                <div class="lg:col-span-8 flex flex-col gap-gutter-xl min-w-0">
                    @if ($course->image)
                        <div class="aspect-video w-full rounded-lg overflow-hidden bg-surface-container border border-outline-variant">
                            <img
                                src="{{ \App\Support\PortalMedia::url($course->image) }}"
                                alt="{{ $course->title }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    @endif

                    <div class="flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md">
                                {{ $course->category }}
                            </span>
                        </div>
                        <h1 class="font-display text-display-lg-mobile sm:text-headline-lg text-on-surface text-balance">
                            {{ $course->title }}
                        </h1>
                        <div class="flex flex-col gap-gutter-md max-w-prose">
                            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                                {{ $course->description }}
                            </p>
                        </div>
                    </div>

                    <section id="persyaratan-peserta" class="flex flex-col gap-gutter-md scroll-mt-24">
                        <h2 class="font-headline text-headline-sm text-on-surface">Persyaratan Peserta</h2>
                        <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-gutter-xl gap-y-gutter-md bg-surface border border-outline-variant rounded-md p-gutter-lg">
                            @foreach ($requirements as $req)
                                <li class="flex items-start gap-gutter-sm font-body text-body-md text-on-surface-variant">
                                    <span class="material-symbols-outlined text-title-md text-secondary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                    <span>{{ $req }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <section id="cara-mendaftar" class="flex flex-col gap-gutter-md scroll-mt-24">
                        <div class="flex flex-col gap-gutter-xs">
                            <h2 class="font-headline text-headline-sm text-on-surface">Cara Mendaftar</h2>
                            <p class="font-body text-body-md text-on-surface-variant">
                                Pendaftaran peserta dilakukan secara offline melalui dua langkah berikut.
                            </p>
                        </div>

                        <ol class="flex flex-col gap-gutter-md">
                            <li class="flex items-start gap-gutter-md bg-surface border border-outline-variant rounded-md p-gutter-lg">
                                <span class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container font-label text-label-lg flex items-center justify-center shrink-0">1</span>
                                <div class="flex flex-col gap-gutter-xs min-w-0">
                                    <span class="font-title text-title-md text-on-surface">Datang ke Bagian Pelatihan Kampus</span>
                                    <p class="font-body text-body-md text-on-surface-variant">
                                        Serahkan berkas pendaftaran ke Bagian Pelatihan Universitas Maritim Samudra Khatulistiwa pada jam kerja (Senin–Jumat, 08.00–16.00 WIB).
                                    </p>
                                </div>
                            </li>
                            <li class="flex items-start gap-gutter-md bg-surface border border-outline-variant rounded-md p-gutter-lg">
                                <span class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container font-label text-label-lg flex items-center justify-center shrink-0">2</span>
                                <div class="flex flex-col gap-gutter-xs min-w-0">
                                    <span class="font-title text-title-md text-on-surface">Hubungi Email Resmi</span>
                                    <p class="font-body text-body-md text-on-surface-variant">
                                        Kirim konfirmasi ketersediaan kursi ke
                                        <a href="mailto:pendaftaran.diklat@umsk.example" class="font-label text-secondary hover:text-primary underline">pendaftaran.diklat@umsk.example</a>
                                        (alamat email contoh, tidak dikirimkan ke pihak mana pun).
                                    </p>
                                </div>
                            </li>
                        </ol>

                        <div class="flex flex-col gap-gutter-md bg-surface border border-outline-variant rounded-md p-gutter-lg">
                            <h3 class="font-title text-title-md text-on-surface">Daftar Persyaratan</h3>
                            <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-gutter-xl gap-y-gutter-md">
                                @foreach ($requirements as $req)
                                    <li class="flex items-start gap-gutter-sm font-body text-body-md text-on-surface-variant">
                                        <span class="material-symbols-outlined text-title-md text-secondary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <span>{{ $req }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </section>

                    <section class="flex flex-col gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <h2 class="font-headline text-headline-sm text-on-surface">Jadwal Kapal Terkait</h2>
                            <p class="font-body text-body-md text-on-surface-variant">
                                Sesi praktik berlayar dan latihan evakuasi laut menggunakan armada kapal latih universitas.
                            </p>
                        </div>

                        @if ($relatedSchedules->isEmpty())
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
                                                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Pelabuhan Keberangkatan</th>
                                                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Tanggal</th>
                                                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-outline-variant">
                                            @foreach ($relatedSchedules as $schedule)
                                                <tr>
                                                    <td class="px-gutter-md py-gutter-md font-title text-title-md text-on-surface">
                                                        <div class="flex items-center gap-gutter-sm">
                                                            <span class="material-symbols-outlined text-title-lg text-primary shrink-0" aria-hidden="true">directions_boat</span>
                                                            <span>{{ $schedule->ship_name }}</span>
                                                        </div>
                                                    </td>
                                                    <td class="px-gutter-md py-gutter-md font-body text-body-md text-on-surface-variant">{{ $schedule->departure_port }}</td>
                                                    <td class="px-gutter-md py-gutter-md font-body text-body-md text-on-surface-variant tabular-nums">
                                                        <div class="font-label text-label-md text-on-surface">{{ \App\Support\PortalFormat::tanggal($schedule->start_date) }}</div>
                                                        <div class="text-label-sm">{{ \App\Support\PortalFormat::tanggal($schedule->end_date) }}</div>
                                                    </td>
                                                    <td class="px-gutter-md py-gutter-md">
                                                        <x-status-badge :status="$schedule->status" />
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
                            <dd class="font-label text-label-md text-on-surface tabular-nums">{{ $course->duration_days }} Hari</dd>
                        </div>
                        <div class="py-gutter-sm last:pb-0 flex items-center justify-between gap-gutter-md">
                            <dt class="inline-flex items-center gap-gutter-xs font-body text-body-md text-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">groups</span>
                                <span>Kuota</span>
                            </dt>
                            <dd class="font-label text-label-md text-on-surface tabular-nums">{{ $course->quota }} Peserta</dd>
                        </div>
                    </dl>

                    <div class="flex flex-col gap-gutter-sm">
                        <a
                            href="{{ route('jadwal-kapal.index') }}"
                            class="inline-flex items-center justify-center gap-gutter-xs w-full px-gutter-md py-3 rounded-default bg-primary text-on-primary font-label text-label-lg hover:bg-on-primary-container transition-colors duration-state-change"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">directions_boat</span>
                            <span>Lihat Jadwal Kapal Latih</span>
                        </a>
                        <a
                            href="#persyaratan-peserta"
                            class="inline-flex items-center justify-center gap-gutter-xs w-full px-gutter-md py-3 rounded-default border border-outline-variant bg-surface text-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                            <span>Lihat Persyaratan</span>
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
