@props(['label' => 'Tabel data'])

<div
    {{ $attributes->merge(['class' => 'w-full overflow-x-auto rounded-card border border-lms-border bg-lms-surface']) }}
    role="region"
    aria-label="{{ $label }}"
    tabindex="0"
>
    {{ $slot }}
</div>
