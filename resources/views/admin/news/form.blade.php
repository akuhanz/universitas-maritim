@php
    $isEdit = $article !== null;
@endphp

<x-layouts.admin
    :title="($isEdit ? 'Ubah' : 'Tambah').' Berita — Admin UMSK'"
    active-menu="berita"
    :section="$isEdit ? 'Ubah Berita' : 'Tambah Berita'"
>
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">
                {{ $isEdit ? 'Ubah Berita Kampus' : 'Tambah Berita Kampus Baru' }}
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Tulis judul, isi berita, tanggal terbit, dan unggah gambar sampul bila diperlukan.
            </p>
        </div>
        <a
            href="{{ route('admin.berita.index') }}"
            class="inline-flex items-center gap-1 font-label text-label-md text-on-surface-variant hover:text-primary"
        >
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.berita.update', $article) : route('admin.berita.store') }}"
        enctype="multipart/form-data"
        class="bg-surface border border-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-5xl"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <label for="title" class="font-label text-label-lg text-on-surface">Judul Berita</label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old('title', $article?->title ?? '') }}"
                    placeholder="Contoh: Simposium Maritim Khatulistiwa 2026"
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
                    value="{{ old('published_at', $article?->published_at?->format('Y-m-d\TH:i') ?? '') }}"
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
            <label for="content" class="font-label text-label-lg text-on-surface">Isi Berita</label>
            <textarea
                id="content"
                name="content"
                rows="9"
                required
                placeholder="Tulis isi berita lengkap. Pisahkan paragraf dengan baris kosong..."
                class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
            >{{ old('content', $article?->content ?? '') }}</textarea>
            @error('content')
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
            @if ($isEdit && $article->image)
                <div class="mt-gutter-xs flex items-center gap-gutter-md">
                    <img
                        src="{{ \App\Support\PortalMedia::url($article->image) }}"
                        alt="Sampul {{ $article->title }}"
                        class="w-24 h-14 object-cover rounded border border-outline-variant"
                    >
                    <span class="font-body text-label-sm text-on-surface-variant">Gambar saat ini; kosongkan untuk mempertahankan.</span>
                </div>
            @endif
        </div>

        @if ($isEdit)
            <div class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-surface-container-low border border-outline-variant">
                <span class="material-symbols-outlined text-body-md text-secondary" aria-hidden="true">link</span>
                <p class="font-body text-body-md text-on-surface-variant">
                    URL publik dipertahankan: <span class="font-label text-label-md text-primary">/berita/{{ $article->slug }}</span>
                </p>
            </div>
        @endif

        <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-end gap-gutter-md">
            <a
                href="{{ route('admin.berita.index') }}"
                class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-outline-variant bg-surface text-primary font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change"
            >
                Batal
            </a>
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Berita</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
