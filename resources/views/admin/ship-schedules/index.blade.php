<x-layouts.admin
    title="Kelola Jadwal Kapal Latih — Admin UMSK"
    active-menu="jadwal"
    section="Jadwal Kapal Latih"
>
    @php
        $start = $schedules->firstItem() ?? 0;
        $end = $schedules->lastItem() ?? 0;
        $total = $schedules->total();
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">Daftar Jadwal Kapal Latih</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Kelola armada, pelabuhan keberangkatan, tanggal pelayaran, dan status operasional kapal latih.
            </p>
        </div>
        <a
            href="{{ route('admin.jadwal-kapal.create') }}"
            class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Jadwal</span>
        </a>
    </div>

    @if (session('status'))
        <div
            x-data="{ tampil: true }"
            x-show="tampil"
            class="bg-secondary-container text-on-secondary-container border border-secondary/30 rounded-md px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md"
        >
            <span class="font-body text-body-md">{{ session('status') }}</span>
            <button type="button" x-on:click="tampil = false" class="font-label text-label-md hover:underline">Tutup</button>
        </div>
    @endif

    @if (session('error'))
        <div
            x-data="{ tampil: true }"
            x-show="tampil"
            class="bg-error/5 text-error border border-error/30 rounded-md px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md"
        >
            <span class="font-body text-body-md">{{ session('error') }}</span>
            <button type="button" x-on:click="tampil = false" class="font-label text-label-md hover:underline">Tutup</button>
        </div>
    @endif

    <form method="GET" action="{{ route('admin.jadwal-kapal.index') }}" class="bg-surface border border-outline-variant rounded-md p-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-wrap items-center gap-gutter-md flex-1">
            <div class="relative w-full sm:w-80">
                <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input
                    id="cari-jadwal"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari kapal, pelabuhan, atau pelatihan..."
                    class="w-full pl-10 pr-gutter-md py-2 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
            </div>
            <select
                name="status"
                aria-label="Filter Status"
                class="px-gutter-md py-2 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
            >
                <option value="">Semua Status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button
                type="submit"
                class="inline-flex items-center gap-1 px-gutter-md py-2 rounded border border-outline-variant bg-surface text-primary font-label text-label-md hover:bg-surface-container-low"
            >
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">filter_list</span>
                <span>Terapkan</span>
            </button>
            @if ($search !== '' || $status !== '')
                <a href="{{ route('admin.jadwal-kapal.index') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary hover:underline">Reset</a>
            @endif
        </div>
        <p class="font-body text-body-md text-on-surface-variant tabular-nums">
            @if ($total === 0)
                Tidak ada jadwal yang cocok
            @else
                Menampilkan {{ $start }}–{{ $end }} dari {{ $total }} jadwal
            @endif
        </p>
    </form>

    <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[880px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-on-surface-variant">Nama Kapal</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Pelatihan</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Pelabuhan</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Mulai</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Selesai</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Status</th>
                        <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($schedules as $schedule)
                        <tr>
                            <td class="px-gutter-lg py-3.5 font-title text-title-md text-on-surface whitespace-nowrap">
                                <span class="inline-flex items-center gap-gutter-sm">
                                    <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">directions_boat</span>
                                    <span>{{ $schedule->ship_name }}</span>
                                </span>
                            </td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface">{{ $schedule->maritimeCourse?->title ?? '—' }}</td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface-variant">{{ $schedule->departure_port }}</td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface-variant tabular-nums whitespace-nowrap">{{ \App\Support\PortalFormat::tanggal($schedule->start_date) }}</td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface-variant tabular-nums whitespace-nowrap">{{ \App\Support\PortalFormat::tanggal($schedule->end_date) }}</td>
                            <td class="px-gutter-md py-3.5">
                                <x-status-badge :status="$schedule->status" />
                            </td>
                            <td class="px-gutter-lg py-3.5 text-right">
                                <div class="inline-flex items-center gap-gutter-sm">
                                    <a
                                        href="{{ route('admin.jadwal-kapal.edit', $schedule) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-outline-variant text-primary hover:bg-surface-container-low font-label text-label-md"
                                    >
                                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                        <span>Ubah</span>
                                    </a>
                                    <x-admin.confirm-delete
                                        :action="route('admin.jadwal-kapal.destroy', $schedule)"
                                        :name="$schedule->ship_name"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                                Belum ada jadwal kapal latih yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $schedules->links('pagination.admin') }}
    </div>
</x-layouts.admin>
