<x-layouts.admin
    title="Manajemen Pengguna — Admin UMSK"
    active-menu="pengguna"
    section="Manajemen Pengguna"
>
    @php
        $start = $users->firstItem() ?? 0;
        $end = $users->lastItem() ?? 0;
        $total = $users->total();
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-on-surface">Manajemen Pengguna</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Kelola akun administrator dan editor yang memiliki akses ke panel admin.
            </p>
        </div>
        <a
            href="{{ route('admin.users.create') }}"
            class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    @if (session('status'))
        <div x-data="{ tampil: true }" x-show="tampil" class="bg-secondary-container text-on-secondary-container border border-secondary/30 rounded-md px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
            <span class="font-body text-body-md">{{ session('status') }}</span>
            <button type="button" x-on:click="tampil = false" class="font-label text-label-md hover:underline">Tutup</button>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ tampil: true }" x-show="tampil" class="bg-error/5 text-error border border-error/30 rounded-md px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
            <span class="font-body text-body-md">{{ session('error') }}</span>
            <button type="button" x-on:click="tampil = false" class="font-label text-label-md hover:underline">Tutup</button>
        </div>
    @endif

    <form method="GET" action="{{ route('admin.users.index') }}" class="bg-surface border border-outline-variant rounded-md p-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-wrap items-center gap-gutter-md flex-1">
            <div class="relative w-full sm:w-80">
                <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input
                    id="cari-pengguna"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari nama, email, atau role..."
                    class="w-full pl-10 pr-gutter-md py-2 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-2 focus:ring-secondary/20"
                >
            </div>
            <button type="submit" class="inline-flex items-center gap-1 px-gutter-md py-2 rounded border border-outline-variant bg-surface text-primary font-label text-label-md hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">filter_list</span>
                <span>Terapkan</span>
            </button>
            @if ($search !== '')
                <a href="{{ route('admin.users.index') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary hover:underline">Reset</a>
            @endif
        </div>
        <p class="font-body text-body-md text-on-surface-variant tabular-nums">
            @if ($total === 0)
                Tidak ada pengguna yang cocok
            @else
                Menampilkan {{ $start }}–{{ $end }} dari {{ $total }} pengguna
            @endif
        </p>
    </form>

    <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[720px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-on-surface-variant">Nama</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Email</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Role</th>
                        <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-on-surface-variant">Konten</th>
                        <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($users as $item)
                        @php
                            $isSelf = auth()->user()?->is($item);
                            $contentCount = $item->news()->count() + $item->announcements()->count();
                        @endphp
                        <tr>
                            <td class="px-gutter-lg py-3.5 font-title text-title-md text-on-surface">
                                {{ $item->name }}
                                @if ($isSelf)
                                    <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded bg-primary-container text-on-primary-container font-label text-label-sm">Anda</span>
                                @endif
                            </td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface-variant break-all">{{ $item->email }}</td>
                            <td class="px-gutter-md py-3.5">
                                @if ($item->isAdmin())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded bg-secondary-container text-on-secondary-container font-label text-label-md">Admin</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded bg-surface-container text-on-surface font-label text-label-md">Editor</span>
                                @endif
                            </td>
                            <td class="px-gutter-md py-3.5 font-body text-body-md text-on-surface-variant tabular-nums">{{ $contentCount }} konten</td>
                            <td class="px-gutter-lg py-3.5 text-right">
                                <div class="inline-flex items-center gap-gutter-sm">
                                    <a
                                        href="{{ route('admin.users.edit', $item) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-outline-variant text-primary hover:bg-surface-container-low font-label text-label-md"
                                    >
                                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                        <span>Ubah</span>
                                    </a>
                                    @if (! $isSelf)
                                        <x-admin.confirm-delete
                                            :action="route('admin.users.destroy', $item)"
                                            :name="$item->name"
                                        />
                                    @else
                                        <span
                                            aria-disabled="true"
                                            title="Akun Anda sendiri tidak dapat dihapus"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-outline-variant text-on-surface-variant/60 font-label text-label-md cursor-not-allowed"
                                        >
                                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">delete</span>
                                            <span>Hapus</span>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                                Belum ada pengguna yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links('pagination.admin') }}
    </div>
</x-layouts.admin>
