@props(['label', 'value', 'hint' => null, 'tone' => 'teal'])

@php
    $toneClasses = [
        'teal' => 'bg-[#DDF1EC] text-[#0B5D51]',
        'warning' => 'bg-[#FFE3B0] text-[#6B3A00]',
        'risk' => 'bg-[#FFD9D2] text-[#7A1F10]',
        'neutral' => 'bg-[#F4F6F5] text-[#52625C]',
    ][$tone] ?? 'bg-[#F4F6F5] text-[#52625C]';
@endphp

<x-card class="h-full">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-sm font-medium text-[#52625C]">{{ $label }}</p>
            <p class="mt-2 text-3xl font-bold tracking-tight text-[#14231F]">{{ $value }}</p>
        </div>

        @isset($icon)
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $toneClasses }}">
                {{ $icon }}
            </span>
        @endisset
    </div>

    @if ($hint)
        <p class="mt-3 text-xs text-[#52625C]">{{ $hint }}</p>
    @endif
</x-card>
