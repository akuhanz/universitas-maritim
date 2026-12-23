@props([
    'active' => 'dashboard',
])

@php
    $user = auth()->user();
    $items = [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'route' => route('admin.dashboard'), 'adminOnly' => false, 'available' => true],
        ['key' => 'pelatihan', 'label' => 'Pelatihan Bahari', 'icon' => 'sailing', 'route' => route('admin.pelatihan-bahari.index'), 'adminOnly' => true, 'available' => true],
        ['key' => 'jadwal', 'label' => 'Jadwal Kapal Latih', 'icon' => 'directions_boat', 'route' => route('admin.jadwal-kapal.index'), 'adminOnly' => true, 'available' => true],
        ['key' => 'berita', 'label' => 'Berita Kampus', 'icon' => 'newspaper', 'route' => route('admin.berita.index'), 'adminOnly' => false, 'available' => true],
        ['key' => 'pengumuman', 'label' => 'Pengumuman', 'icon' => 'campaign', 'route' => route('admin.pengumuman.index'), 'adminOnly' => false, 'available' => true],
        ['key' => 'program-studi', 'label' => 'Program Studi', 'icon' => 'school', 'route' => route('admin.program-studi.index'), 'adminOnly' => true, 'available' => true],
        ['key' => 'fasilitas', 'label' => 'Fasilitas', 'icon' => 'apartment', 'route' => route('admin.fasilitas.index'), 'adminOnly' => true, 'available' => true],
        ['key' => 'pengaturan', 'label' => 'Pengaturan', 'icon' => 'settings', 'route' => route('admin.pengaturan.index'), 'adminOnly' => true, 'available' => true],
        ['key' => 'pengguna', 'label' => 'Manajemen Pengguna', 'icon' => 'manage_accounts', 'route' => route('admin.users.index'), 'adminOnly' => true, 'available' => true],
    ];
@endphp

<div class="h-16 px-gutter-lg flex items-center gap-gutter-md border-b border-primary-container/20 shrink-0">
    <div class="w-9 h-9 rounded bg-secondary text-on-secondary flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-title-lg text-accent" aria-hidden="true">anchor</span>
    </div>
    <div class="flex flex-col">
        <span class="font-title text-title-md text-on-primary leading-tight">UMSK Admin</span>
        <span class="font-label text-label-sm text-accent">Panel Terpadu</span>
    </div>
</div>

<nav aria-label="Navigasi Admin" class="px-gutter-md py-gutter-lg flex flex-col gap-gutter-xs flex-1">
    @foreach ($items as $item)
        @if ($item['adminOnly'] && ! $user?->isAdmin())
            @continue
        @endif

        @if ($item['available'])
            <a
                href="{{ $item['route'] }}"
                @class([
                    'flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded font-label text-label-lg transition-colors duration-state-change',
                    'bg-secondary text-on-secondary' => $active === $item['key'],
                    'text-primary-container hover:bg-primary-container/10 hover:text-on-primary' => $active !== $item['key'],
                ])
                @if ($active === $item['key']) aria-current="page" @endif
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                <span>{{ $item['label'] }}</span>
            </a>
        @else
            <span
                aria-disabled="true"
                title="Segera hadir"
                class="flex items-center justify-between gap-gutter-sm px-gutter-md py-2.5 rounded text-primary-container/60 font-label text-label-lg cursor-not-allowed"
            >
                <span class="inline-flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </span>
                <span class="font-label text-label-sm text-accent/70">Segera</span>
            </span>
        @endif
    @endforeach
</nav>

<div class="p-gutter-md border-t border-primary-container/20 flex flex-col gap-gutter-xs shrink-0">
    <a
        href="{{ route('beranda') }}"
        class="flex items-center gap-gutter-sm px-gutter-md py-2 rounded text-primary-container hover:text-on-primary font-label text-label-md transition-colors duration-state-change"
    >
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
        <span>Lihat Portal Publik</span>
    </a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button
            type="submit"
            class="w-full flex items-center gap-gutter-sm px-gutter-md py-2 rounded text-accent hover:bg-primary-container/10 font-label text-label-md transition-colors duration-state-change text-left"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
            <span>Keluar</span>
        </button>
    </form>
</div>
