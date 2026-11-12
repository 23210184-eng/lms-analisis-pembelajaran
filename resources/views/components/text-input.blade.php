@props(['disabled' => false])

@php
    $inputName = $attributes->get('name');
    $hasValidationError = $inputName && collect($errors->getBags())->contains(fn ($errorBag) => $errorBag->has($inputName));
@endphp

<input @disabled($disabled) {{ $attributes->class(['!border-[#E4B4AB]' => $hasValidationError])->merge(['class' => 'min-h-[44px] rounded-control border border-lms-border bg-lms-surface px-3 py-2 text-sm text-lms-text shadow-sm focus:border-lms-accent focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60']) }}>
