@props([
    'name',
    'filled' => false,
    'class' => 'text-[24px]',
])

<span
    class="material-symbols-outlined {{ $class }}"
    style="font-variation-settings: 'FILL' {{ $filled ? '1' : '0' }};"
>{{ $name }}</span>
