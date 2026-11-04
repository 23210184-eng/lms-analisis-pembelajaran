@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])

@php
    $baseClasses = 'inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#0F6B5E] focus:ring-offset-2';
    $variantClasses = match ($variant) {
        'secondary' => 'border border-[#DDE5E1] bg-white text-[#14231F] hover:bg-[#F4F6F5]',
        default => 'bg-[#0F6B5E] text-white hover:bg-[#0B5D51]',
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
