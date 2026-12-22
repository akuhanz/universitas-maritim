@php
    $isEdit = $announcement !== null;
@endphp

<x-layouts.admin
    :title="($isEdit ? 'Ubah' : 'Tambah').' Pengumuman — Admin UMSK'"
    active-menu="pengumuman"
    :section="$isEdit ? 'Ubah Pengumuman' : 'Tambah Pengumuman'"
>
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">
                {{ $isEdit ? 'Ubah Pengumuman Resmi' : 'Tambah Pengumuman Resmi Baru' }}
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Tulis judul, isi pemberitahuan, dan tanggal terbit pengumuman.
            </p>
        </div>
        <a
            href="{{ route('admin.pengumuman.index') }}"
            class="inline-flex items-center gap-1 font-label text-label-md text-on-surface-variant hover:text-primary"
        >
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.pengumuman.update', $announcement) : route('admin.pengumuman.store') }}"
        class="bg-surface border border-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-5xl"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <label for="title" class="font-label text-label-lg text-on-surface">Judul Pengumuman</label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old('title', $announcement?->title ?? '') }}"
                    placeholder="Contoh: Jadwal Pendaftaran Taruna Gelombang Baru"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                @error('title')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="published_at" class="font-label text-label-lg text-on-surface">Tanggal Terbit</label>
                <input
                    id="published_at"
                    name="published_at"
                    type="datetime-local"
                    value="{{ old('published_at', $announcement?->published_at?->format('Y-m-d\TH:i') ?? '') }}"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md tabular-nums focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                <p class="font-body text-label-sm text-on-surface-variant">
                    {{ $isEdit ? 'Kosongkan untuk mempertahankan tanggal terbit saat ini.' : 'Kosongkan agar diisi waktu sekarang.' }}
                </p>
                @error('published_at')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="content" class="font-label text-label-lg text-on-surface">Isi Pengumuman</label>
            <textarea
                id="content"
                name="content"
                rows="7"
                required
                placeholder="Tulis informasi resmi, persyaratan, dan langkah yang perlu diikuti..."
                class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
            >{{ old('content', $announcement?->content ?? '') }}</textarea>
            @error('content')
                <p class="font-body text-body-md text-error">{{ $message }}</p>
            @enderror
        </div>

        @if ($isEdit)
            <div class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-surface-container-low border border-outline-variant">
                <span class="material-symbols-outlined text-body-md text-secondary" aria-hidden="true">link</span>
                <p class="font-body text-body-md text-on-surface-variant">
                    URL publik dipertahankan: <span class="font-label text-label-md text-primary">/pengumuman/{{ $announcement->slug }}</span>
                </p>
            </div>
        @endif

        <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-end gap-gutter-md">
            <a
                href="{{ route('admin.pengumuman.index') }}"
                class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-outline-variant bg-surface text-primary font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change"
            >
                Batal
            </a>
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Pengumuman</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
