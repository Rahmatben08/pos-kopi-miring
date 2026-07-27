@props([
    'active' => false,
])

@php
$activeClasses = $active
    ? 'text-brand-accent'
    : 'text-on-surface-variant hover:text-on-surface';
@endphp

<a {{ $attributes->merge(['class' => "flex flex-col items-center gap-0.5 px-3 py-1.5 rounded-xl transition-colors relative {$activeClasses}"]) }}>
    {{ $slot }}
    @if($active)
        <span class="absolute -top-0.5 left-1/2 -translate-x-1/2 w-6 h-0.5 rounded-full bg-brand-accent"></span>
    @endif
</a>
