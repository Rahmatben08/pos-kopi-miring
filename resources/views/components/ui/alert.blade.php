@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => false,
])

@php
$variantClasses = match ($variant) {
    'info' => 'bg-primary-container/30 text-on-primary-container border-primary/30',
    'success' => 'bg-success/10 text-success border-success/30',
    'warning' => 'bg-warning/10 text-on-error-container border-warning/30',
    'error' => 'bg-error-container text-on-error-container border-error/30',
    default => 'bg-surface-container text-on-surface border-outline-variant/30',
};

$icon = match ($variant) {
    'info' => 'info',
    'success' => 'check_circle',
    'warning' => 'warning',
    'error' => 'error',
    default => 'info',
};
@endphp

<div {{ $attributes->merge(['class' => "flex items-start gap-3 p-4 rounded-lg border {$variantClasses}"]) }}>
    <x-icon name="{{ $icon }}" class="text-[20px] flex-shrink-0 mt-0.5" :filled="true" />
    <div class="flex-1">
        @if ($title)
            <p class="font-label-md text-label-md">{{ $title }}</p>
        @endif
        @if ($slot->isNotEmpty())
            <p class="font-body-sm text-body-sm mt-1">{{ $slot }}</p>
        @endif
    </div>
    @if ($dismissible)
        <button onclick="this.parentElement.remove()" class="p-1 rounded hover:bg-black/5">
            <x-icon name="close" class="text-[16px]" />
        </button>
    @endif
</div>
