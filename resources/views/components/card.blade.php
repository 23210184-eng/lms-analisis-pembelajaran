@props(['padding' => 'p-[22px]'])

<div {{ $attributes->merge(['class' => 'rounded-card border border-lms-border bg-lms-surface shadow-sm']) }}>
    <div class="{{ $padding }}">
        {{ $slot }}
    </div>
</div>
