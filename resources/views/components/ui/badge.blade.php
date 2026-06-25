@props([
    'variant' => 'default',
    'size' => 'md',
])

@php
$classes = match ($variant) {
    'default' => 'bg-surface-container text-on-surface-variant border-outline-variant/30',
    'primary' => 'bg-brand-accent/10 text-brand-accent border-brand-accent/30',
    'success' => 'bg-success/10 text-success border-success/30',
    'warning' => 'bg-warning/10 text-warning border-warning/30',
    'error' => 'bg-error/10 text-error border-error/30',
};

$sizeClasses = match ($size) {
    'sm' => 'px-2 py-0.5 text-xs',
    'md' => 'px-2.5 py-1 text-sm',
    'lg' => 'px-3 py-1.5 text-base',
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center font-label-sm rounded-full border {$classes} {$sizeClasses}"]) }}>
    {{ $slot }}
</span>
