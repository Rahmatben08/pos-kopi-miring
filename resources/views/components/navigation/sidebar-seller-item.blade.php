@props([
    'active' => false,
])

@php
$activeClasses = $active
    ? 'bg-brand-accent/10 text-brand-accent border-brand-accent'
    : 'text-on-surface-variant hover:bg-surface-container border-transparent';
@endphp

<a {{ $attributes->merge(['class' => "flex items-center gap-sm px-sm py-2 font-label-md text-label-md rounded-lg transition-colors border-l-4 {$activeClasses}"]) }}>
    {{ $slot }}
</a>
