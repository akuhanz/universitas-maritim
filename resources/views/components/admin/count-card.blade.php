@props([
    'label',
    'count',
    'icon',
    'tone' => 'primary',
    'footerText' => '',
    'manageUrl' => null,
])

@php
    $tones = [
        'primary' => 'bg-primary-container text-on-primary-container',
        'secondary' => 'bg-secondary-container text-on-secondary-container',
        'accent' => 'bg-accent-container text-on-accent-container',
    ];
@endphp

<div class="bg-surface border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md">
    <div class="flex items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <span class="font-label text-label-md text-on-surface-variant">{{ $label }}</span>
            <span class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $count }}</span>
        </div>
        <div class="w-11 h-11 rounded {{ $tones[$tone] ?? $tones['primary'] }} flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">{{ $icon }}</span>
        </div>
    </div>
    <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
        <span class="font-body text-body-md text-on-surface-variant tabular-nums">{{ $footerText }}</span>
        @if ($manageUrl)
            <a href="{{ $manageUrl }}" class="font-label text-label-md text-secondary hover:text-primary hover:underline">Kelola →</a>
        @else
            <span aria-disabled="true" title="Segera hadir" class="font-label text-label-md text-secondary/60 cursor-not-allowed">Kelola →</span>
        @endif
    </div>
</div>
