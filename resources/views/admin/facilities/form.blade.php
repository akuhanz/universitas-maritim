@php
    $isEdit = $facility !== null;
@endphp

<x-layouts.admin
    :title="($isEdit ? 'Ubah' : 'Tambah').' Fasilitas — Admin UMSK'"
    active-menu="fasilitas"
    :section="$isEdit ? 'Ubah Fasilitas' : 'Tambah Fasilitas'"
>
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">
                {{ $isEdit ? 'Ubah Fasilitas Kampus' : 'Tambah Fasilitas Kampus Baru' }}
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Lengkapi nama, deskripsi, dan gambar fasilitas untuk portal publik.
            </p>
        </div>
        <a href="{{ route('admin.fasilitas.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-on-surface-variant hover:text-primary">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.fasilitas.update', $facility) : route('admin.fasilitas.store') }}"
        enctype="multipart/form-data"
        class="bg-surface border border-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-5xl"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <label for="name" class="font-label text-label-lg text-on-surface">Nama Fasilitas</label>
            <input
                id="name"
                name="name"
                type="text"
                maxlength="150"
                required
                value="{{ old('name', $facility?->name ?? '') }}"
                placeholder="Contoh: Full Mission Bridge Simulator"
                class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
            >
            @error('name')
                <p class="font-body text-body-md text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="image" class="font-label text-label-lg text-on-surface">Gambar Fasilitas</label>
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
            @if ($isEdit && $facility->image)
                <div class="mt-gutter-xs flex items-center gap-gutter-md">
                    <img src="{{ \App\Support\PortalMedia::url($facility->image) }}" alt="{{ $facility->name }}" class="w-24 h-14 object-cover rounded border border-outline-variant">
                    <span class="font-body text-label-sm text-on-surface-variant">Gambar saat ini; kosongkan untuk mempertahankan.</span>
                </div>
            @endif
        </div>

        @if ($isEdit)
            <div class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-surface-container-low border border-outline-variant">
                <span class="material-symbols-outlined text-body-md text-secondary" aria-hidden="true">link</span>
                <p class="font-body text-body-md text-on-surface-variant">
                    URL publik dipertahankan: <span class="font-label text-label-md text-primary">/fasilitas/{{ $facility->slug }}</span>
                </p>
            </div>
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <label for="description" class="font-label text-label-lg text-on-surface">Deskripsi Fasilitas</label>
            <textarea
                id="description"
                name="description"
                rows="6"
                required
                placeholder="Jelaskan fungsi fasilitas dan manfaatnya bagi pembelajaran taruna..."
                class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
            >{{ old('description', $facility?->description ?? '') }}</textarea>
            @error('description')
                <p class="font-body text-body-md text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-end gap-gutter-md">
            <a href="{{ route('admin.fasilitas.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-outline-variant bg-surface text-primary font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Fasilitas</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
