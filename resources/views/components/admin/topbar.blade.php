@props([
    'section' => 'Dashboard Ringkasan',
])

@php
    $user = auth()->user();
    $initials = collect(preg_split('/\s+/', trim((string) $user?->name)) ?: [])
        ->filter()
        ->take(2)
        ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
@endphp

<header class="h-16 bg-surface border-b border-outline-variant px-gutter-lg lg:px-gutter-xl flex items-center justify-between gap-gutter-md shrink-0">
    <div class="flex items-center gap-gutter-sm min-w-0">
        <button
            type="button"
            x-on:click="sidebarOpen = true"
            aria-label="Buka navigasi admin"
            class="lg:hidden w-9 h-9 rounded border border-outline-variant text-on-surface flex items-center justify-center shrink-0"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
        </button>
        <span class="font-label text-label-md text-on-surface-variant hidden sm:inline">Admin Portal</span>
        <span class="material-symbols-outlined text-body-md text-on-surface-variant hidden sm:inline" aria-hidden="true">chevron_right</span>
        <span class="font-label text-label-md text-primary truncate">{{ $section }}</span>
    </div>

    <div class="flex items-center gap-gutter-md shrink-0">
        <div class="flex flex-col text-right">
            <span class="font-label text-label-lg text-on-surface truncate max-w-[160px] sm:max-w-none">{{ $user?->name }}</span>
            <span class="font-label text-label-sm text-secondary">{{ $user?->isAdmin() ? 'Administrator' : 'Editor Konten' }}</span>
        </div>
        <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-label text-label-lg shrink-0">
            {{ $initials }}
        </div>
    </div>
</header>
