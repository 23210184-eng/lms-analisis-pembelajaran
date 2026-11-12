@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[13px] font-semibold text-lms-text']) }}>
    {{ $value ?? $slot }}
</label>
