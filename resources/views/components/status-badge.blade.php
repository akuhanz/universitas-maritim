@props([
    'status',
])

@php
    $config = match ($status) {
        'berlangsung' => [
            'label' => 'Berlangsung',
            'class' => 'bg-primary-container text-on-primary-container',
            'dot' => 'bg-primary',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'class' => 'bg-surface-container-high text-on-surface-variant',
            'dot' => 'bg-outline',
        ],
        'dibatalkan' => [
            'label' => 'Dibatalkan',
            'class' => 'bg-error/10 text-error',
            'dot' => 'bg-error',
        ],
        default => [
            'label' => 'Dijadwalkan',
            'class' => 'bg-secondary-container text-on-secondary-container',
            'dot' => 'bg-secondary',
        ],
    };
@endphp

<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label text-label-md whitespace-nowrap {{ $config['class'] }}">
    <span class="w-1.5 h-1.5 rounded-full {{ $config['dot'] }}" aria-hidden="true"></span>
    <span>{{ $config['label'] }}</span>
</span>
