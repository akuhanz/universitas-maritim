<x-layouts.public title="Jadwal Kapal Latih — Universitas Maritim Samudra Khatulistiwa" active-menu="jadwal-kapal">
    <section class="py-10 lg:py-section bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('beranda')],
                ['label' => 'Jadwal Kapal Latih'],
            ]" />

            <x-page-header
                title="Jadwal Kapal Latih"
                description="Agenda pelayaran praktik, rute pelabuhan singgah, serta jadwal operasional armada kapal latih Universitas Maritim Samudra Khatulistiwa."
                :badge="$activeShipsCount . ' Kapal Latih Aktif'"
                badge-icon="directions_boat"
            />

            <form method="GET" action="{{ route('jadwal-kapal.index') }}" class="mt-gutter-xl bg-surface-container-low border border-outline-variant rounded-md p-gutter-md sm:p-gutter-lg flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:items-end gap-gutter-md w-full lg:w-auto">
                    <div class="flex flex-col gap-gutter-xs min-w-0 sm:min-w-[200px]">
                        <label for="filter-bulan" class="font-label text-label-md text-on-surface">Filter Bulan</label>
                        <select
                            id="filter-bulan"
                            name="bulan"
                            onchange="this.form.submit()"
                            class="w-full rounded-default border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"
                        >
                            <option value="">Semua Bulan</option>
                            @foreach ($months as $value => $label)
                                <option value="{{ $value }}" @selected($activeMonth === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-gutter-xs min-w-0 sm:min-w-[200px]">
                        <label for="filter-status" class="font-label text-label-md text-on-surface">Filter Status</label>
                        <select
                            id="filter-status"
                            name="status"
                            onchange="this.form.submit()"
                            class="w-full rounded-default border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"
                        >
                            <option value="">Semua Status</option>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($activeStatus === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-gutter-sm sm:col-span-2 lg:col-span-1">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center px-gutter-md py-2.5 rounded-default bg-primary text-on-primary font-label text-label-md hover:bg-on-primary-container transition-colors duration-state-change"
                        >
                            Terapkan
                        </button>
                        @if ($activeMonth !== '' || $activeStatus !== '')
                            <a
                                href="{{ route('jadwal-kapal.index') }}"
                                class="inline-flex items-center justify-center px-gutter-md py-2.5 rounded-default border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:bg-surface-container transition-colors duration-state-change"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </div>

                <p class="font-label text-label-md text-on-surface-variant tabular-nums shrink-0">
                    Menampilkan {{ $schedules->count() }} jadwal kapal
                </p>
            </form>

            <div class="mt-gutter-lg border border-outline-variant rounded-md overflow-hidden bg-surface">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[780px]">
                        <thead class="bg-primary text-on-primary">
                            <tr>
                                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md">Nama Kapal</th>
                                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md">Pelatihan</th>
                                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md">Pelabuhan</th>
                                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md">Tanggal Mulai</th>
                                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md">Tanggal Selesai</th>
                                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @forelse ($schedules as $schedule)
                                <tr class="hover:bg-surface-container-low transition-colors duration-state-change">
                                    <td class="px-gutter-lg py-gutter-md font-title text-title-md text-on-surface">
                                        <div class="flex items-center gap-gutter-sm">
                                            <span class="material-symbols-outlined text-title-lg text-primary shrink-0" aria-hidden="true">directions_boat</span>
                                            <span>{{ $schedule->ship_name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface">
                                        <a
                                            href="{{ route('pelatihan-bahari.show', $schedule->maritimeCourse->slug) }}"
                                            class="hover:text-secondary transition-colors duration-state-change"
                                        >
                                            {{ $schedule->maritimeCourse->title }}
                                        </a>
                                    </td>
                                    <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $schedule->departure_port }}</td>
                                    <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant tabular-nums whitespace-nowrap">{{ \App\Support\PortalFormat::tanggal($schedule->start_date) }}</td>
                                    <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant tabular-nums whitespace-nowrap">{{ \App\Support\PortalFormat::tanggal($schedule->end_date) }}</td>
                                    <td class="px-gutter-lg py-gutter-md">
                                        <x-status-badge :status="$schedule->status" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                                        Tidak ada jadwal kapal latih yang sesuai dengan filter yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
