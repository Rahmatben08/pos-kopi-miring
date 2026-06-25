@props([
    'title' => 'Kopi Miring',
])

<a href="{{ route('admin.dashboard') }}" class="flex items-center gap-sm">
    <x-icon name="local_cafe" :filled="true" class="text-[28px] text-brand-accent" />
    <span class="font-headline-sm text-headline-sm text-white tracking-tight">{{ $title }}</span>
</a>
