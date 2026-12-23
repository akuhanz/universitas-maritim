<x-layouts.admin
    title="Pengaturan Konten — Admin UMSK"
    active-menu="pengaturan"
    section="Pengaturan"
>
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">Pengaturan Sambutan &amp; Visi-Misi</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Kelola identitas rektor, sambutan, visi, dan misi yang tampil di halaman beranda portal publik.
            </p>
        </div>
        <a
            href="{{ route('admin.dashboard') }}"
            class="inline-flex items-center gap-1 font-label text-label-md text-on-surface-variant hover:text-primary"
        >
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    @if (session('status'))
        <div x-data="{ tampil: true }" x-show="tampil" class="bg-secondary-container text-on-secondary-container border border-secondary/30 rounded-md px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
            <span class="font-body text-body-md">{{ session('status') }}</span>
            <button type="button" x-on:click="tampil = false" class="font-label text-label-md hover:underline">Tutup</button>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('admin.pengaturan.update') }}"
        enctype="multipart/form-data"
        class="bg-surface border border-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-5xl"
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <label for="rector_name" class="font-label text-label-lg text-on-surface">Nama Rektor</label>
                <input
                    id="rector_name"
                    name="rector_name"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old('rector_name', $form['rector_name']) }}"
                    placeholder="Contoh: Prof. Dr. Capt. Hendra Wijaya, M.Mar."
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                @error('rector_name')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="rector_photo" class="font-label text-label-lg text-on-surface">Foto Rektor</label>
                <input
                    id="rector_photo"
                    name="rector_photo"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
                <p class="font-body text-label-sm text-on-surface-variant">Format JPG, PNG, atau WebP, maksimal 2 MB.</p>
                @error('rector_photo')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
                @if ($form['rector_photo'])
                    <div class="mt-gutter-xs flex items-center gap-gutter-md">
                        <img
                            src="{{ \App\Support\PortalMedia::url($form['rector_photo']) }}"
                            alt="Foto Rektor"
                            class="w-16 h-20 object-cover rounded border border-outline-variant"
                        >
                        <span class="font-body text-label-sm text-on-surface-variant">Foto saat ini; kosongkan untuk mempertahankan.</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="sambutan" class="font-label text-label-lg text-on-surface">Sambutan Rektor</label>
            <textarea
                id="sambutan"
                name="sambutan"
                rows="7"
                required
                placeholder="Isi sambutan rektor. Pisahkan paragraf dengan baris kosong..."
                class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
            >{{ old('sambutan', $form['sambutan']) }}</textarea>
            <p class="font-body text-label-sm text-on-surface-variant">Paragraf dipisahkan oleh baris kosong; paragraf pertama menjadi judul di beranda.</p>
            @error('sambutan')
                <p class="font-body text-body-md text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="visi" class="font-label text-label-lg text-on-surface">Visi</label>
            <textarea
                id="visi"
                name="visi"
                rows="4"
                required
                placeholder="Tuliskan visi universitas..."
                class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
            >{{ old('visi', $form['visi']) }}</textarea>
            @error('visi')
                <p class="font-body text-body-md text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="misi" class="font-label text-label-lg text-on-surface">Misi</label>
            <textarea
                id="misi"
                name="misi"
                rows="7"
                required
                placeholder="Satu butir misi per baris, misalnya: Misi pertama: deskripsi..."
                class="w-full px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
            >{{ old('misi', $form['misi']) }}</textarea>
            <p class="font-body text-label-sm text-on-surface-variant">Satu butir per baris; setiap baris ditampilkan sebagai satu poin misi.</p>
            @error('misi')
                <p class="font-body text-body-md text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-end gap-gutter-md">
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Pengaturan</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
