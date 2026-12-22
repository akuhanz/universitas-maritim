<x-layouts.admin
    title="Kelola Berita Kampus — Admin UMSK"
    active-menu="berita"
    section="Berita Kampus"
>
    @php
        $start = $news->firstItem() ?? 0;
        $end = $news->lastItem() ?? 0;
        $total = $news->total();
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">Daftar Berita Kampus</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Kelola liputan, artikel resmi, dan gambar sampul yang tampil di portal publik.
            </p>
        </div>
        <a
            href="{{ route('admin.berita.create') }}"
            class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Berita</span>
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

    <form method="GET" action="{{ route('admin.berita.index') }}" class="bg-surface border border-outline-variant rounded-md p-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-wrap items-center gap-gutter-md flex-1">
            <div class="relative w-full sm:w-80">
                <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input
                    id="cari-berita"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari judul, slug, atau isi berita..."
                    class="w-full pl-10 pr-gutter-md py-2 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
            </div>
            <button
                type="submit"
                class="inline-flex items-center gap-1 px-gutter-md py-2 rounded border border-outline-variant bg-surface text-primary font-label text-label-md hover:bg-surface-container-low"
            >
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">filter_list</span>
                <span>Terapkan</span>
            </button>
            @if ($search !== '')
                <a href="{{ route('admin.berita.index') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary hover:underline">Reset</a>
            @endif
        </div>
        <p class="font-body text-body-md text-on-surface-variant tabular-nums">
            @if ($total === 0)
                Tidak ada berita yang cocok
            @else
                Menampilkan {{ $start }}–{{ $end }} dari {{ $total }} berita
            @endif
        </p>
    </form>

    <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[780px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-on-surface-variant">Judul Berita</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Penulis</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Terbit</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Gambar</th>
                        <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($news as $article)
                        <tr>
                            <td class="px-gutter-lg py-3.5">
                                <div class="flex flex-col gap-0.5">
                                    <span class="font-title text-title-md text-on-surface">{{ $article->title }}</span>
                                    <span class="font-label text-label-sm text-on-surface-variant break-all">{{ $article->slug }}</span>
                                </div>
                            </td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface-variant whitespace-nowrap">{{ $article->user?->name ?? '—' }}</td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface-variant tabular-nums whitespace-nowrap">
                                {{ $article->published_at ? \App\Support\PortalFormat::tanggal($article->published_at) : '—' }}
                            </td>
                            <td class="px-gutter-md py-3.5">
                                @if ($article->image)
                                    <img
                                        src="{{ \App\Support\PortalMedia::url($article->image) }}"
                                        alt="Sampul {{ $article->title }}"
                                        class="w-20 h-12 object-cover rounded border border-outline-variant"
                                    >
                                @else
                                    <span class="font-body text-body-md text-on-surface-variant">—</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-3.5 text-right">
                                <div class="inline-flex items-center gap-gutter-sm">
                                    <a
                                        href="{{ route('admin.berita.edit', $article) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-outline-variant text-primary hover:bg-surface-container-low font-label text-label-md"
                                    >
                                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                        <span>Ubah</span>
                                    </a>
                                    <x-admin.confirm-delete
                                        :action="route('admin.berita.destroy', $article)"
                                        :name="$article->title"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                                Belum ada berita yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $news->links('pagination.admin') }}
    </div>
</x-layouts.admin>
