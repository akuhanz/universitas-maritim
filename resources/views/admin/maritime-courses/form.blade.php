@php
    $isEdit = $course !== null;
    $status = (string) old('is_published', $course ? ($course->is_published ? '1' : '0') : '1');
@endphp

<x-layouts.admin
    :title="($isEdit ? 'Ubah' : 'Tambah').' Pelatihan Bahari — Admin UMSK'"
    active-menu="pelatihan"
    :section="$isEdit ? 'Ubah Pelatihan' : 'Tambah Pelatihan'"
>
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">
                {{ $isEdit ? 'Ubah Pelatihan Bahari' : 'Tambah Pelatihan Bahari Baru' }}
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Lengkapi detail program diklat, kuota peserta, durasi, persyaratan, dan status pendaftaran.
            </p>
        </div>
        <a
            href="{{ route('admin.pelatihan-bahari.index') }}"
            class="inline-flex items-center gap-1 font-label text-label-md text-on-surface-variant hover:text-primary"
        >
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.pelatihan-bahari.update', $course) : route('admin.pelatihan-bahari.store') }}"
        enctype="multipart/form-data"
        class="bg-surface border border-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-5xl"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <label for="title" class="font-label text-label-lg text-on-surface">Nama Pelatihan</label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old('title', $course?->title ?? '') }}"
                    placeholder="Contoh: Basic Safety Training (BST)"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                @error('title')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="category" class="font-label text-label-lg text-on-surface">Kategori</label>
                <input
                    id="category"
                    name="category"
                    type="text"
                    maxlength="100"
                    required
                    list="kategori-pelatihan"
                    value="{{ old('category', $course?->category ?? '') }}"
                    placeholder="Contoh: Keselamatan"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                <datalist id="kategori-pelatihan">
                    @foreach ($categories as $item)
                        <option value="{{ $item }}"></option>
                    @endforeach
                </datalist>
                @error('category')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="duration_days" class="font-label text-label-lg text-on-surface">Durasi Pelatihan (Hari)</label>
                <input
                    id="duration_days"
                    name="duration_days"
                    type="number"
                    min="1"
                    max="65535"
                    required
                    value="{{ old('duration_days', $course?->duration_days ?? '') }}"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md tabular-nums focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                @error('duration_days')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="quota" class="font-label text-label-lg text-on-surface">Kuota Peserta</label>
                <input
                    id="quota"
                    name="quota"
                    type="number"
                    min="1"
                    max="65535"
                    required
                    value="{{ old('quota', $course?->quota ?? 24) }}"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md tabular-nums focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                @error('quota')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="is_published" class="font-label text-label-lg text-on-surface">Status Pendaftaran</label>
                <select
                    id="is_published"
                    name="is_published"
                    required
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                    <option value="1" @selected($status === '1')>Dibuka</option>
                    <option value="0" @selected($status === '0')>Draf</option>
                </select>
                @error('is_published')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="image" class="font-label text-label-lg text-on-surface">Gambar Sampul</label>
                <input
                    id="image"
                    name="image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                <p class="font-body text-label-sm text-on-surface-variant">Format JPG, PNG, atau WebP, maksimal 2 MB.</p>
                @error('image')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
                @if ($isEdit && $course->image)
                    <div class="mt-gutter-xs flex items-center gap-gutter-md">
                        <img
                            src="{{ \App\Support\PortalMedia::url($course->image) }}"
                            alt="Sampul {{ $course->title }}"
                            class="w-24 h-14 object-cover rounded border border-outline-variant"
                        >
                        <span class="font-body text-label-sm text-on-surface-variant">Gambar saat ini; kosongkan untuk mempertahankan.</span>
                    </div>
                @endif
            </div>
        </div>

        @if ($isEdit)
            <div class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-surface-container-low border border-outline-variant">
                <span class="material-symbols-outlined text-body-md text-secondary" aria-hidden="true">link</span>
                <p class="font-body text-body-md text-on-surface-variant">
                    URL publik dipertahankan: <span class="font-label text-label-md text-primary">/pelatihan-bahari/{{ $course->slug }}</span>
                </p>
            </div>
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <label for="description" class="font-label text-label-lg text-on-surface">Deskripsi Singkat Pelatihan</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                required
                placeholder="Jelaskan kompetensi utama, materi teori, dan praktik lapangan yang akan ditempuh peserta..."
                class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
            >{{ old('description', $course?->description ?? '') }}</textarea>
            @error('description')
                <p class="font-body text-body-md text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="requirements" class="font-label text-label-lg text-on-surface">Persyaratan Peserta</label>
            <textarea
                id="requirements"
                name="requirements"
                rows="3"
                required
                placeholder="Satu persyaratan per baris, misalnya: Warga Negara Indonesia minimal usia 18 tahun"
                class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
            >{{ old('requirements', $course?->requirements ?? '') }}</textarea>
            @error('requirements')
                <p class="font-body text-body-md text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-end gap-gutter-md">
            <a
                href="{{ route('admin.pelatihan-bahari.index') }}"
                class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-outline-variant bg-surface text-primary font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change"
            >
                Batal
            </a>
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Pelatihan</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
