@props([
    'tag' => 'a',
    'variant' => 'primary',
    'size' => 'md',
    'type' => null,
])

@php
$classes = match ($variant) {
    'primary' => 'bg-brand-accent text-white hover:bg-brand-accent/90 shadow-level-1',
    'secondary' => 'bg-surface-container-high text-on-surface hover:bg-surface-container-highest',
    'outline' => 'border border-outline text-on-surface hover:bg-surface-container-low',
    'ghost' => 'text-on-surface-variant hover:bg-surface-container-low',
    'danger' => 'bg-error text-on-error hover:bg-error/90',
    'success' => 'bg-success text-white hover:bg-success/90',
    default => 'bg-primary text-on-primary hover:bg-primary/90',
};

$sizeClasses = match ($size) {
    'sm' => 'px-3 py-1.5 text-sm',
    'md' => 'px-4 py-2 text-base',
    'lg' => 'px-6 py-3 text-lg',
    default => 'px-4 py-2 text-base',
};
@endphp

<{{ $tag }}
    {{ $attributes->merge([
        'type' => $type,
        'class' => "inline-flex items-center justify-center gap-2 font-label-md rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-brand-accent/50 {$classes} {$sizeClasses}"
    ]) }}
>
    {{ $slot }}
</{{ $tag }}>
