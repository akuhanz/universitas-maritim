@php
    $isEdit = $program !== null;
@endphp

<x-layouts.admin
    :title="($isEdit ? 'Ubah' : 'Tambah').' Program Studi — Admin UMSK'"
    active-menu="program-studi"
    :section="$isEdit ? 'Ubah Program Studi' : 'Tambah Program Studi'"
>
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">
                {{ $isEdit ? 'Ubah Program Studi' : 'Tambah Program Studi Baru' }}
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Lengkapi nama, jenjang, dan deskripsi program studi untuk portal publik.
            </p>
        </div>
        <a href="{{ route('admin.program-studi.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-on-surface-variant hover:text-primary">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.program-studi.update', $program) : route('admin.program-studi.store') }}"
        class="bg-surface border border-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-5xl"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <label for="name" class="font-label text-label-lg text-on-surface">Nama Program Studi</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old('name', $program?->name ?? '') }}"
                    placeholder="Contoh: Nautika"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                @error('name')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="degree" class="font-label text-label-lg text-on-surface">Jenjang</label>
                <select
                    id="degree"
                    name="degree"
                    required
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                    <option value="">Pilih jenjang</option>
                    @foreach ($degrees as $item)
                        <option value="{{ $item }}" @selected(old('degree', $program?->degree ?? '') === $item)>{{ $item }}</option>
                    @endforeach
                </select>
                @error('degree')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        @if ($isEdit)
            <div class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-surface-container-low border border-outline-variant">
                <span class="material-symbols-outlined text-body-md text-secondary" aria-hidden="true">link</span>
                <p class="font-body text-body-md text-on-surface-variant">
                    URL publik dipertahankan: <span class="font-label text-label-md text-primary">/program-studi/{{ $program->slug }}</span>
                </p>
            </div>
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <label for="description" class="font-label text-label-lg text-on-surface">Deskripsi Program Studi</label>
            <textarea
                id="description"
                name="description"
                rows="6"
                required
                placeholder="Jelaskan profil lulusan, kompetensi, dan fokus pembelajaran program studi..."
                class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
            >{{ old('description', $program?->description ?? '') }}</textarea>
            @error('description')
                <p class="font-body text-body-md text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-end gap-gutter-md">
            <a href="{{ route('admin.program-studi.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-outline-variant bg-surface text-primary font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Program Studi</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
