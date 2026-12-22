@props([
    'course',
])

@php
    $badgeClass = ($course['badge_variant'] ?? 'teal') === 'gold'
        ? 'bg-accent-container text-on-accent-container'
        : 'bg-secondary-container text-on-secondary-container';
    $quotaRemaining = $course['quota_remaining'] ?? max(0, $course['quota'] - ($course['quota_filled'] ?? 0));
@endphp

<article class="h-full flex flex-col justify-between bg-surface border border-outline-variant rounded-md p-gutter-lg gap-gutter-lg">
    <div class="flex flex-col gap-gutter-md">
        <header class="flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <span class="inline-flex items-center px-3 py-1 rounded-full font-label text-label-md {{ $badgeClass }}">
                    {{ $course['category'] }}
                </span>
                <span class="inline-flex items-center gap-1 font-label text-label-md text-on-surface-variant tabular-nums shrink-0">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">schedule</span>
                    <span>{{ $course['duration_days'] }} Hari</span>
                </span>
            </div>
            <h3 class="font-title text-title-lg text-on-surface text-balance">
                {{ $course['title'] }}
            </h3>
        </header>
        <p class="font-body text-body-md text-on-surface-variant text-pretty">
            {{ $course['description'] }}
        </p>
    </div>
    <footer class="pt-gutter-md border-t border-outline-variant flex items-center justify-between gap-gutter-md">
        <div class="flex flex-col min-w-0">
            <span class="font-label text-label-sm text-on-surface-variant">Sisa Kuota</span>
            <span class="font-label text-label-lg text-on-surface tabular-nums">{{ $quotaRemaining }} / {{ $course['quota'] }} Peserta</span>
        </div>
        <a
            href="{{ route('pelatihan-bahari.show', $course['slug']) }}"
            class="inline-flex items-center justify-center shrink-0 px-gutter-md py-2.5 rounded-default bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-on-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary whitespace-nowrap"
        >
            Lihat Detail
        </a>
    </footer>
</article>
