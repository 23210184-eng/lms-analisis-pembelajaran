@props(['title', 'config', 'subtitle' => null, 'label' => null, 'canvasId' => null])

<x-card {{ $attributes->merge(['class' => 'h-full']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <h2 class="text-lg font-extrabold text-lms-text">{{ $title }}</h2>

            @if ($subtitle)
                <p class="mt-1 text-sm text-lms-muted">{{ $subtitle }}</p>
            @endif
        </div>

        @isset($action)
            <div class="shrink-0">
                {{ $action }}
            </div>
        @endisset
    </div>

    <div class="mt-4 h-64">
        <canvas
            @if ($canvasId) id="{{ $canvasId }}" @endif
            data-chart="{{ $config }}"
            aria-label="{{ $label ?? $title }}"
            role="img"
        ></canvas>
    </div>

    @isset($summary)
        <div class="mt-4">
            {{ $summary }}
        </div>
    @endisset

    {{ $slot }}
</x-card>
