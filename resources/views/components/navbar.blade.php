@props([
    'active' => 'beranda',
])

@php
    $navItems = [
        ['key' => 'beranda', 'label' => 'Beranda', 'href' => route('beranda')],
        ['key' => 'berita', 'label' => 'Berita', 'href' => route('berita.index')],
        ['key' => 'pengumuman', 'label' => 'Pengumuman', 'href' => route('pengumuman.index')],
        ['key' => 'program-studi', 'label' => 'Program Studi', 'href' => route('program-studi.index')],
        ['key' => 'fasilitas', 'label' => 'Fasilitas', 'href' => route('fasilitas.index')],
        ['key' => 'pelatihan-bahari', 'label' => 'Pelatihan Bahari', 'href' => route('pelatihan-bahari.index')],
        ['key' => 'jadwal-kapal', 'label' => 'Jadwal Kapal', 'href' => route('jadwal-kapal.index')],
    ];
    $accountLabel = auth()->check() ? 'Dashboard' : 'Masuk';
    $accountHref = auth()->check() ? route('admin.dashboard') : route('login');
    $accountIcon = auth()->check() ? 'dashboard' : 'login';
@endphp

<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-40 bg-surface border-b border-outline-variant"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl h-16 lg:h-20 flex items-center justify-between gap-gutter-sm lg:gap-gutter-lg">
        <a
            href="{{ route('beranda') }}"
            class="flex items-center gap-gutter-sm lg:gap-gutter-md min-w-0 shrink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary rounded-default"
        >
            <div class="w-9 h-9 lg:w-10 lg:h-10 rounded-default bg-primary text-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg lg:text-headline-sm text-accent" aria-hidden="true">anchor</span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-title text-title-md text-on-surface leading-tight truncate">Samudra Khatulistiwa</span>
                <span class="font-label text-label-sm text-secondary truncate">Universitas Maritim</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg shrink-0">
            @foreach ($navItems as $item)
                @php $isActive = $active === $item['key']; @endphp
                <a
                    href="{{ $item['href'] }}"
                    @class([
                        'font-label text-label-lg py-1 transition-colors duration-state-change whitespace-nowrap',
                        'text-primary border-b-2 border-accent' => $isActive,
                        'text-on-surface-variant hover:text-primary' => ! $isActive,
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <a
            href="{{ $accountHref }}"
            class="hidden lg:inline-flex items-center gap-gutter-sm px-gutter-md py-2 rounded bg-primary text-on-primary font-label text-label-lg shrink-0 hover:bg-primary/90 transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $accountIcon }}</span>
            <span>{{ $accountLabel }}</span>
        </a>

        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="mobile-drawer"
            :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
            class="lg:hidden w-10 h-10 rounded-default border border-outline-variant bg-surface text-primary flex items-center justify-center shrink-0 hover:bg-surface-container-low transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary"
        >
            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    <nav
        id="mobile-drawer"
        aria-label="Navigasi Mobile"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-state-change duration-state-change"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="lg:hidden border-t border-outline-variant bg-surface px-4 sm:px-6 py-gutter-md"
    >
        <ul class="flex flex-col divide-y divide-outline-variant">
            @foreach ($navItems as $item)
                @php $isActive = $active === $item['key']; @endphp
                <li>
                    <a
                        href="{{ $item['href'] }}"
                        @click="open = false"
                        @class([
                            'flex items-center justify-between py-3 font-label text-label-lg transition-colors duration-state-change',
                            'text-primary' => $isActive,
                            'text-on-surface-variant hover:text-primary' => ! $isActive,
                        ])
                    >
                        <span>{{ $item['label'] }}</span>
                        @if ($isActive)
                            <span class="w-2 h-2 rounded-full bg-accent shrink-0" aria-hidden="true"></span>
                        @endif
                    </a>
                </li>
            @endforeach
            </ul>

            <a
                href="{{ $accountHref }}"
                @click="open = false"
                class="mt-gutter-md flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary/90 transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $accountIcon }}</span>
                <span>{{ $accountLabel }}</span>
            </a>
        </nav>
</header>
