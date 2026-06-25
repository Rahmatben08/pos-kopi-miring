@props([
    'tabs' => [],
])

<div class="border-b border-outline-variant/30 mb-md">
    <nav class="flex gap-sm -mb-px">
        @foreach ($tabs as $tab)
            <a
                href="{{ $tab['href'] }}"
                class="px-4 py-2 font-label-md text-label-md border-b-2 transition-colors {{ ($tab['active'] ?? false) ? 'border-brand-accent text-brand-accent' : 'border-transparent text-on-surface-variant hover:text-primary hover:border-outline-variant' }}"
            >
                {{ $tab['label'] }}
            </a>
        @endforeach
    </nav>
</div>
