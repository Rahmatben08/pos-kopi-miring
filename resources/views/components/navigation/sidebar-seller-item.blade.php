@props([
    'active' => false,
])

@php
$activeClasses = $active
    ? 'bg-brand-accent/15 text-brand-accent border-brand-accent'
    : 'text-white/70 hover:text-white hover:bg-white/5 border-transparent';
@endphp

<a {{ $attributes->merge(['class' => "flex items-center gap-sm px-sm py-2 font-label-md text-label-md rounded-lg transition-colors border-l-4 {$activeClasses}"]) }}>
    {{ $slot }}
</a>
