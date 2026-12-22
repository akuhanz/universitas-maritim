@props([
    'title',
    'description' => null,
    'badge' => null,
    'badgeIcon' => null,
    'badgeVariant' => 'outline',
    'meta' => null,
])

@php
    $badgeClasses = match ($badgeVariant) {
        'teal' => 'bg-secondary-container text-on-secondary-container',
        default => 'bg-surface border border-outline-variant text-on-surface',
    };
@endphp

<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-md lg:gap-gutter-xl pb-gutter-lg border-b border-outline-variant">
    <div class="flex flex-col gap-gutter-sm max-w-2xl">
        <h1 class="font-display text-display-lg-mobile sm:text-headline-lg text-on-surface text-balance">
            {{ $title }}
        </h1>
        @if ($description)
            <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant text-pretty">
                {{ $description }}
            </p>
        @endif
    </div>

    @if ($badge)
        <div class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded-default font-label text-label-md shrink-0 self-start lg:self-end {{ $badgeClasses }}">
            @if ($badgeIcon)
                <span class="material-symbols-outlined text-title-md text-secondary shrink-0" aria-hidden="true">{{ $badgeIcon }}</span>
            @endif
            <span>{{ $badge }}</span>
        </div>
    @elseif ($meta)
        <p class="font-label text-label-md text-on-surface-variant tabular-nums shrink-0 self-start lg:self-end">
            {{ $meta }}
        </p>
    @endif
</div>
