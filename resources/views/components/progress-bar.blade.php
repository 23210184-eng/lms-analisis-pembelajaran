@props(['value' => 0, 'target' => null, 'label' => null, 'tone' => null])

@php
    $value = max(0, min(100, (int) $value));
    $target = $target !== null
        ? max(0, min(100, (int) $target))
        : (int) config('lms.mastery.mastered');
    $masteredThreshold = (int) config('lms.mastery.mastered');
    $practiceThreshold = (int) config('lms.mastery.practice');
    $tone = $tone ?? ($value >= $masteredThreshold
        ? 'good'
        : ($value >= $practiceThreshold ? 'warning' : 'risk'));
    $barClasses = match ($tone) {
        'good' => 'bg-[#0F6B5E]',
        'warning' => 'bg-[#D69E2E]',
        'risk' => 'bg-[#C2412D]',
        default => 'bg-[#0F6B5E]',
    };
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    @if ($label)
        <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium text-[#14231F]">{{ $label }}</span>
            <span class="shrink-0 font-semibold text-[#52625C]">{{ $value }}%</span>
        </div>
    @endif

    <div class="relative">
        <div class="h-2.5 overflow-hidden rounded-full bg-[#EDF1EF]"
            role="progressbar"
            aria-valuenow="{{ $value }}"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-label="{{ $label ?? 'Progres' }}">
            <div class="h-full rounded-full {{ $barClasses }}" style="width: {{ $value }}%"></div>
        </div>

        <span class="pointer-events-none absolute top-1/2 h-4 w-0.5 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#14231F]/40"
            style="left: {{ $target }}%"
            title="Target {{ $target }}%"></span>
    </div>
</div>
