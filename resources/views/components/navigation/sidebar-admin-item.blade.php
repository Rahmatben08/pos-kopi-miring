@props([
    'active' => false,
])

@php
$activeClasses = $active
    ? 'bg-brand-accent/15 text-brand-accent border-l-4 border-brand-accent'
    : 'text-white/70 hover:text-white hover:bg-white/5 border-l-4 border-transparent';
@endphp

<a {{ $attributes->merge(['class' => "flex items-center gap-sm px-sm py-2 rounded-r-lg transition-colors {$activeClasses}"]) }}>
    {{ $slot }}
</a>
