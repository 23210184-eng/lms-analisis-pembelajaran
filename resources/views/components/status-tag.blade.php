@props(['variant' => 'neutral', 'label' => null])

@php
    $classes = match ($variant) {
        'good', 'success', 'dikuasai' => 'bg-lms-accent-soft text-lms-accent-ink',
        'warning', 'waspada', 'perlu-latihan' => 'bg-lms-warning-soft text-lms-warning-ink',
        'risk', 'danger', 'risiko', 'belum-dikuasai' => 'bg-lms-danger-soft text-lms-danger-ink',
        default => 'bg-lms-neutral-soft text-lms-muted',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-chip px-2.5 py-1 text-[13px] font-semibold {$classes}"]) }}>
    {{ $label ?? $slot }}
</span>
