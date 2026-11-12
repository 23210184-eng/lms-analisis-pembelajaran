@props(['label', 'name', 'id' => null, 'value' => null, 'options' => [], 'placeholder' => null])

@php
    $selectId = $id ?? 'select-'.str_replace(['[', ']', '.'], ['-', '', '-'], $name);
    $selectedValue = old($name, $value);
@endphp

<div class="space-y-1.5">
    <label for="{{ $selectId }}" class="block text-[13px] font-semibold text-lms-text">
        {{ $label }}
    </label>

    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' => 'block h-11 min-h-[44px] w-full rounded-control border border-lms-border bg-lms-surface px-3 text-sm text-lms-text focus:border-lms-accent focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2']) }}
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $selectedValue === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach

        {{ $slot }}
    </select>

    @error($name)
        <p class="text-[13px] font-medium text-lms-danger-ink" role="alert">{{ $message }}</p>
    @enderror
</div>
