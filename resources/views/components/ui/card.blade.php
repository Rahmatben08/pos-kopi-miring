@props([
    'hover' => false,
    'padding' => 'md',
])

@php
$paddingClasses = match ($padding) {
    'none' => '',
    'sm' => 'p-3',
    'md' => 'p-4',
    'lg' => 'p-6',
    default => 'p-4',
};

$hoverClasses = $hover ? 'hover:shadow-level-2 transition-shadow' : '';
@endphp

<div {{ $attributes->merge(['class' => "bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/20 {$paddingClasses} {$hoverClasses}"]) }}>
    {{ $slot }}
</div>
