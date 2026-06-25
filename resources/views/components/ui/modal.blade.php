@props([
    'show' => false,
    'size' => 'md',
    'title' => null,
    'position' => 'center',
])

@php
$sizeClasses = match ($size) {
    'sm' => 'max-w-sm',
    'md' => 'max-w-lg',
    'lg' => 'max-w-2xl',
    'xl' => 'max-w-4xl',
    'full' => 'max-w-full mx-4',
    default => 'max-w-lg',
};
@endphp

<div
    x-data="{ open: @js($show) }"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    x-show="open"
    x-cloak
    style="display: none;"
>
    <div
        class="fixed inset-0 bg-black/50"
        @click="open = false"
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    ></div>

    <div
        class="relative bg-surface-bright rounded-xl shadow-level-2 w-full {{ $sizeClasses }} max-h-[90vh] overflow-y-auto"
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
    >
        @if ($title)
        <div class="flex items-center justify-between p-4 border-b border-outline-variant/30">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">{{ $title }}</h3>
            <button @click="open = false" class="p-1 rounded-full hover:bg-surface-container-low">
                <x-icon name="close" class="text-[20px]" />
            </button>
        </div>
        @endif

        <div class="p-4">
            {{ $slot }}
        </div>
    </div>
</div>
