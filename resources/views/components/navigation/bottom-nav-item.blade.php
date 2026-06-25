@props([
    'active' => false,
])

@php
$activeClasses = $active
    ? 'bg-gold text-on-primary'
    : 'text-on-surface-variant hover:bg-surface-container-low';
@endphp

<a {{ $attributes->merge(['class' => "flex flex-col items-center gap-1 px-2 py-2 rounded-lg transition-colors {$activeClasses}"]) }}>
    {{ $slot }}
</a>
