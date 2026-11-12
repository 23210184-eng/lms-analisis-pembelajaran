@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])

@php
    $baseClasses = 'inline-flex min-h-[44px] items-center justify-center gap-2 rounded-control px-4 py-2.5 text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60';
    $variantClasses = match ($variant) {
        'secondary' => 'border border-lms-border bg-lms-surface text-lms-text hover:bg-lms-bg',
        'danger' => 'bg-lms-danger-ink text-white hover:bg-lms-danger-ink/90',
        default => 'bg-lms-accent text-white hover:bg-lms-accent-hover',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses}"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses}"]) }}>
        {{ $slot }}
    </button>
@endif
