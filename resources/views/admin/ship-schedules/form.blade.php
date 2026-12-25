@php
    use Illuminate\Support\Carbon;

    $isEdit = $schedule !== null;
    $activeStatus = (string) old('status', $schedule?->status ?? 'dijadwalkan');
    $today = Carbon::now('Asia/Makassar')->toDateString();
    $savedStart = $schedule?->start_date?->toDateString();
    $startMin = $isEdit && $savedStart !== null && $savedStart < $today ? $savedStart : $today;
    $currentStart = (string) old('start_date', $savedStart ?? '');
    $endDateMin = $currentStart !== '' ? $currentStart : $today;
@endphp

<x-layouts.admin
    :title="($isEdit ? 'Ubah' : 'Tambah').' Jadwal Kapal Latih — Admin UMSK'"
    active-menu="jadwal"
    :section="$isEdit ? 'Ubah Jadwal' : 'Tambah Jadwal'"
>
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">
                {{ $isEdit ? 'Ubah Jadwal Kapal Latih' : 'Tambah Jadwal Kapal Latih Baru' }}
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Tentukan pelatihan, nama kapal, pelabuhan keberangkatan, rentang tanggal, dan status pelayaran.
            </p>
        </div>
        <a
            href="{{ route('admin.jadwal-kapal.index') }}"
            class="inline-flex items-center gap-1 font-label text-label-md text-on-surface-variant hover:text-primary"
        >
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.jadwal-kapal.update', $schedule) : route('admin.jadwal-kapal.store') }}"
        class="bg-surface border border-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-5xl"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <label for="maritime_course_id" class="font-label text-label-lg text-on-surface">Pelatihan Bahari</label>
                <select
                    id="maritime_course_id"
                    name="maritime_course_id"
                    required
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                    <option value="">Pilih Pelatihan</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) old('maritime_course_id', $schedule?->maritime_course_id ?? '') === (string) $course->id)>
                            {{ $course->title }}
                        </option>
                    @endforeach
                </select>
                <p class="font-body text-label-sm text-on-surface-variant">Hanya pelatihan yang dipublikasikan yang dapat dipilih.</p>
                @error('maritime_course_id')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="status" class="font-label text-label-lg text-on-surface">Status Jadwal</label>
                <select
                    id="status"
                    name="status"
                    required
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected($activeStatus === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="ship_name" class="font-label text-label-lg text-on-surface">Nama Kapal</label>
                <input
                    id="ship_name"
                    name="ship_name"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old('ship_name', $schedule?->ship_name ?? '') }}"
                    placeholder="Contoh: KRI Arung Samudra"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                @error('ship_name')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="departure_port" class="font-label text-label-lg text-on-surface">Pelabuhan Keberangkatan</label>
                <input
                    id="departure_port"
                    name="departure_port"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old('departure_port', $schedule?->departure_port ?? '') }}"
                    placeholder="Contoh: Pelabuhan Tanjung Priok"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                @error('departure_port')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="start_date" class="font-label text-label-lg text-on-surface">Tanggal Mulai</label>
                <input
                    id="start_date"
                    name="start_date"
                    type="date"
                    min="{{ $startMin }}"
                    required
                    value="{{ old('start_date', $schedule?->start_date?->format('Y-m-d') ?? '') }}"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md tabular-nums focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                <p class="font-body text-label-sm text-on-surface-variant">Tanggal mulai tidak boleh sebelum hari ini.</p>
                @error('start_date')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="end_date" class="font-label text-label-lg text-on-surface">Tanggal Selesai</label>
                <input
                    id="end_date"
                    name="end_date"
                    type="date"
                    min="{{ $endDateMin }}"
                    required
                    value="{{ old('end_date', $schedule?->end_date?->format('Y-m-d') ?? '') }}"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md tabular-nums focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                <p class="font-body text-label-sm text-on-surface-variant">Tanggal selesai tidak boleh sebelum tanggal mulai.</p>
                @error('end_date')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <script>
            document.getElementById('start_date').addEventListener('change', function () {
                if (this.value) {
                    document.getElementById('end_date').min = this.value;
                }
            });
        </script>

        <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-end gap-gutter-md">
            <a
                href="{{ route('admin.jadwal-kapal.index') }}"
                class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-outline-variant bg-surface text-primary font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change"
            >
                Batal
            </a>
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Jadwal</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
