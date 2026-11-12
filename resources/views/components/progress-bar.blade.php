@props(['value' => null, 'target' => null, 'label' => null, 'tone' => null, 'valueLabel' => null])

@php
    $hasValue = $value !== null;
    $value = $hasValue ? max(0, min(100, (int) $value)) : 0;
    $target = $target !== null
        ? max(0, min(100, (int) $target))
        : (int) config('lms.mastery.mastered');
    $masteredThreshold = (int) config('lms.mastery.mastered');
    $practiceThreshold = (int) config('lms.mastery.practice');
    $tone = $tone ?? ($value >= $masteredThreshold
        ? 'good'
        : ($value >= $practiceThreshold ? 'warning' : 'risk'));
    $barClasses = match ($tone) {
        'good' => 'bg-lms-accent',
        'warning' => 'bg-lms-warning-bar',
        'risk' => 'bg-lms-danger-ink',
        default => 'bg-lms-accent',
    };
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    @if (! $hasValue)
        <div class="flex items-center justify-between gap-3 text-[13px]">
            @if ($label)
                <span class="font-semibold text-lms-text">{{ $label }}</span>
            @endif
            <span class="shrink-0 font-semibold text-lms-muted">Belum ada data</span>
        </div>
    @else
        @if ($label)
            <div class="flex items-center justify-between gap-3 text-[13px]">
                <span class="font-semibold text-lms-text">{{ $label }}</span>
                <span class="shrink-0 font-semibold text-lms-muted">{{ $valueLabel ?? $value.'%' }}</span>
            </div>
        @endif

        <div class="relative">
            <div class="h-2.5 overflow-hidden rounded-[6px] bg-lms-neutral-soft"
                role="progressbar"
                aria-valuenow="{{ $value }}"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-label="{{ $label ?? 'Progres' }}">
                <div class="h-full rounded-[6px] {{ $barClasses }}" style="width: {{ $value }}%"></div>
            </div>

            <span class="pointer-events-none absolute top-1/2 h-4 w-0.5 -translate-x-1/2 -translate-y-1/2 rounded-chip bg-lms-text/40"
                style="left: {{ $target }}%"
                title="Target {{ $target }}%"></span>
        </div>
    @endif
</div>
