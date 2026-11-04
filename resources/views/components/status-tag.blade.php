@props(['variant' => 'neutral', 'label' => null])

@php
    $classes = match ($variant) {
        'good', 'success', 'dikuasai' => 'bg-[#DDF1EC] text-[#0B5D51]',
        'warning', 'waspada', 'perlu-latihan' => 'bg-[#FFE3B0] text-[#6B3A00]',
        'risk', 'danger', 'risiko', 'belum-dikuasai' => 'bg-[#FFD9D2] text-[#7A1F10]',
        default => 'bg-[#F4F6F5] text-[#52625C]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {$classes}"]) }}>
    {{ $label ?? $slot }}
</span>
