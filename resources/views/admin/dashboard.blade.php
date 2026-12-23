<x-layouts.admin active-menu="dashboard" section="Dashboard Ringkasan">
    <div class="flex flex-wrap items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">Dashboard Ringkasan Modul</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Rekapitulasi jumlah data aktif pada seluruh modul portal Universitas Maritim Samudra Khatulistiwa.
            </p>
        </div>
        @if (auth()->user()->isAdmin())
            <a
                href="{{ route('admin.pelatihan-bahari.create') }}"
                class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tambah Pelatihan</span>
            </a>
        @else
            <span
                aria-disabled="true"
                title="Khusus administrator"
                class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary/70 text-on-primary font-label text-label-lg opacity-70 cursor-not-allowed"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tambah Pelatihan</span>
            </span>
        @endif
    </div>

    @if (auth()->user()->isAdmin())
        <div class="flex flex-wrap items-center gap-x-gutter-lg gap-y-gutter-xs px-gutter-lg py-gutter-md rounded-md border border-primary-container bg-primary-container text-on-primary-container font-label text-label-md">
            <span class="inline-flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">manage_accounts</span>
                <span>{{ $summary['users'] }} akun pengguna</span>
            </span>
            <span class="inline-flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">tune</span>
                <span>{{ $summary['settings'] }} pengaturan konten</span>
            </span>
        </div>
    @endif

    <section aria-label="Jumlah Data Tiap Modul" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
        <x-admin.count-card
            label="Pelatihan Bahari"
            :count="$counts['maritime_courses']"
            icon="sailing"
            tone="secondary"
            :footer-text="$summary['published_courses'].' dipublikasikan'"
            :manage-url="auth()->user()->isAdmin() ? route('admin.pelatihan-bahari.index') : null"
        />
        <x-admin.count-card
            label="Jadwal Kapal Latih"
            :count="$counts['ship_schedules']"
            icon="directions_boat"
            tone="primary"
            :footer-text="$summary['ongoing_schedules'].' sedang berlangsung'"
            :manage-url="auth()->user()->isAdmin() ? route('admin.jadwal-kapal.index') : null"
        />
        <x-admin.count-card
            label="Berita Kampus"
            :count="$counts['news']"
            icon="newspaper"
            tone="accent"
            :footer-text="$summary['news_this_month'].' terbit bulan ini'"
            :manage-url="route('admin.berita.index')"
        />
        <x-admin.count-card
            label="Pengumuman Resmi"
            :count="$counts['announcements']"
            icon="campaign"
            tone="accent"
            :footer-text="$summary['announcements_this_month'].' terbit bulan ini'"
            :manage-url="route('admin.pengumuman.index')"
        />
        <x-admin.count-card
            label="Program Studi"
            :count="$counts['study_programs']"
            icon="school"
            tone="primary"
            :footer-text="'Jenjang '.$summary['degrees']"
            :manage-url="auth()->user()->isAdmin() ? route('admin.program-studi.index') : null"
        />
        <x-admin.count-card
            label="Fasilitas Kampus"
            :count="$counts['facilities']"
            icon="apartment"
            tone="secondary"
            footer-text="Simulator, lab dan dermaga"
            :manage-url="auth()->user()->isAdmin() ? route('admin.fasilitas.index') : null"
        />
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
            <div class="px-gutter-lg py-gutter-md border-b border-outline-variant flex items-center justify-between gap-gutter-md">
                <h2 class="font-title text-title-lg text-on-surface">Pelatihan Bahari Terdekat</h2>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.pelatihan-bahari.index') }}" class="font-label text-label-md text-secondary hover:text-primary hover:underline">Semua Pelatihan →</a>
                @else
                    <span aria-disabled="true" title="Segera hadir" class="font-label text-label-md text-secondary/60 cursor-not-allowed">Semua Pelatihan →</span>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[560px]">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface-variant">Nama Pelatihan</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant">Kategori</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant">Durasi</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant">Kuota</th>
                            <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($recentCourses as $course)
                            <tr>
                                <td class="px-gutter-lg py-3.5 font-title text-title-md text-on-surface">{{ $course->title }}</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface-variant">{{ $course->category }}</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface-variant tabular-nums">{{ $course->duration_days }} Hari</td>
                                <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface tabular-nums">{{ $course->quota }} Peserta</td>
                                <td class="px-gutter-lg py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded bg-secondary-container text-on-secondary-container font-label text-label-md">
                                        Dibuka
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-gutter-lg py-gutter-lg text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada pelatihan yang dipublikasikan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-title text-title-lg text-on-surface">Aksi Cepat</h2>
            <div class="flex flex-col gap-gutter-sm">
                @foreach ([
                    ['icon' => 'newspaper', 'label' => 'Tambah Berita Kampus', 'url' => route('admin.berita.create')],
                    ['icon' => 'campaign', 'label' => 'Tambah Pengumuman Resmi', 'url' => route('admin.pengumuman.create')],
                ] as $action)
                    <a
                        href="{{ $action['url'] }}"
                        class="flex items-center justify-between gap-gutter-md p-gutter-md rounded border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change"
                    >
                        <span class="flex items-center gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-secondary" aria-hidden="true">{{ $action['icon'] }}</span>
                            <span class="font-label text-label-lg text-on-surface">{{ $action['label'] }}</span>
                        </span>
                        <span class="material-symbols-outlined text-body-md text-on-surface-variant" aria-hidden="true">chevron_right</span>
                    </a>
                @endforeach
                @if (auth()->user()->isAdmin())
                    @foreach ([
                        ['icon' => 'add_circle', 'label' => 'Tambah Pelatihan Bahari', 'url' => route('admin.pelatihan-bahari.create')],
                        ['icon' => 'table_rows', 'label' => 'Kelola Tabel Pelatihan', 'url' => route('admin.pelatihan-bahari.index')],
                        ['icon' => 'calendar_month', 'label' => 'Cek Jadwal Kapal Latih', 'url' => route('admin.jadwal-kapal.index')],
                        ['icon' => 'add_circle', 'label' => 'Tambah Program Studi', 'url' => route('admin.program-studi.create')],
                        ['icon' => 'school', 'label' => 'Kelola Program Studi', 'url' => route('admin.program-studi.index')],
                        ['icon' => 'add_circle', 'label' => 'Tambah Fasilitas', 'url' => route('admin.fasilitas.create')],
                        ['icon' => 'apartment', 'label' => 'Kelola Fasilitas', 'url' => route('admin.fasilitas.index')],
                        ['icon' => 'settings', 'label' => 'Kelola Pengaturan', 'url' => route('admin.pengaturan.index')],
                        ['icon' => 'manage_accounts', 'label' => 'Kelola Pengguna', 'url' => route('admin.users.index')],
                    ] as $action)
                        <a
                            href="{{ $action['url'] }}"
                            class="flex items-center justify-between gap-gutter-md p-gutter-md rounded border border-outline-variant hover:bg-surface-container-low transition-colors duration-state-change"
                        >
                            <span class="flex items-center gap-gutter-sm">
                                <span class="material-symbols-outlined text-title-md text-secondary" aria-hidden="true">{{ $action['icon'] }}</span>
                                <span class="font-label text-label-lg text-on-surface">{{ $action['label'] }}</span>
                            </span>
                            <span class="material-symbols-outlined text-body-md text-on-surface-variant" aria-hidden="true">chevron_right</span>
                        </a>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
</x-layouts.admin>
