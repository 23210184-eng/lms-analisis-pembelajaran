@props(['label', 'value', 'hint' => null, 'tone' => 'teal'])

@php
    $toneClasses = [
        'teal' => 'bg-lms-accent-soft text-lms-accent-ink',
        'warning' => 'bg-lms-warning-soft text-lms-warning-ink',
        'risk' => 'bg-lms-danger-soft text-lms-danger-ink',
        'neutral' => 'bg-lms-neutral-soft text-lms-muted',
    ][$tone] ?? 'bg-lms-neutral-soft text-lms-muted';
@endphp

<x-card class="h-full">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[13px] font-semibold text-lms-muted">{{ $label }}</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-lms-text">{{ $value }}</p>
        </div>

        @isset($icon)
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-control {{ $toneClasses }}">
                {{ $icon }}
            </span>
        @endisset
    </div>

    @if ($hint)
        <p class="mt-3 text-[13px] text-lms-muted">{{ $hint }}</p>
    @endif
</x-card>
