<x-layouts.admin
    title="Kelola Program Studi — Admin UMSK"
    active-menu="program-studi"
    section="Program Studi"
>
    @php
        $start = $programs->firstItem() ?? 0;
        $end = $programs->lastItem() ?? 0;
        $total = $programs->total();
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">Daftar Program Studi</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Kelola program studi, jenjang, dan deskripsi yang tampil di portal publik.
            </p>
        </div>
        <a
            href="{{ route('admin.program-studi.create') }}"
            class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Program Studi</span>
        </a>
    </div>

    @if (session('status'))
        <div x-data="{ tampil: true }" x-show="tampil" class="bg-secondary-container text-on-secondary-container border border-secondary/30 rounded-md px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
            <span class="font-body text-body-md">{{ session('status') }}</span>
            <button type="button" x-on:click="tampil = false" class="font-label text-label-md hover:underline">Tutup</button>
        </div>
    @endif

    <form method="GET" action="{{ route('admin.program-studi.index') }}" class="bg-surface border border-outline-variant rounded-md p-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-wrap items-center gap-gutter-md flex-1">
            <div class="relative w-full sm:w-80">
                <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input
                    id="cari-program-studi"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari nama, slug, atau jenjang..."
                    class="w-full pl-10 pr-gutter-md py-2 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
            </div>
            <select name="jenjang" aria-label="Filter Jenjang" class="px-gutter-md py-2 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20">
                <option value="">Semua Jenjang</option>
                @foreach ($degrees as $item)
                    <option value="{{ $item }}" @selected($degree === $item)>{{ $item }}</option>
                @endforeach
            </select>
            <button type="submit" class="inline-flex items-center gap-1 px-gutter-md py-2 rounded border border-outline-variant bg-surface text-primary font-label text-label-md hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">filter_list</span>
                <span>Terapkan</span>
            </button>
            @if ($search !== '' || $degree !== '')
                <a href="{{ route('admin.program-studi.index') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary hover:underline">Reset</a>
            @endif
        </div>
        <p class="font-body text-body-md text-on-surface-variant tabular-nums">
            @if ($total === 0)
                Tidak ada program studi yang cocok
            @else
                Menampilkan {{ $start }}–{{ $end }} dari {{ $total }} program studi
            @endif
        </p>
    </form>

    <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[720px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-on-surface-variant">Slug</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Nama Program Studi</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Jenjang</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Deskripsi</th>
                        <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($programs as $program)
                        <tr>
                            <td class="px-gutter-lg py-3.5 font-label text-label-md text-on-surface-variant break-all">{{ $program->slug }}</td>
                            <td class="px-gutter-md py-3.5 font-title text-title-md text-on-surface">{{ $program->name }}</td>
                            <td class="px-gutter-md py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded bg-secondary-container text-on-secondary-container font-label text-label-md">{{ $program->degree }}</span>
                            </td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($program->description, 80) }}</td>
                            <td class="px-gutter-lg py-3.5 text-right">
                                <div class="inline-flex items-center gap-gutter-sm">
                                    <a href="{{ route('admin.program-studi.edit', $program) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-outline-variant text-primary hover:bg-surface-container-low font-label text-label-md">
                                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                        <span>Ubah</span>
                                    </a>
                                    <x-admin.confirm-delete :action="route('admin.program-studi.destroy', $program)" :name="$program->name" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                                Belum ada program studi yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $programs->links('pagination.admin') }}
    </div>
</x-layouts.admin>
