@props([
    'name',
    'filled' => false,
    'class' => 'text-[24px]',
])

<span
    class="material-symbols-outlined {{ $class }}"
    style="font-family: 'Material Symbols Outlined'; font-variation-settings: 'FILL' {{ $filled ? '1' : '0' }}; font-weight: normal; font-style: normal; line-height: 1; letter-spacing: normal; text-transform: none; display: inline-block; white-space: nowrap; word-wrap: normal; direction: ltr; -webkit-font-smoothing: antialiased; font-feature-settings: 'liga';"
>{{ $name }}</span>
