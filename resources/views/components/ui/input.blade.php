@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'placeholder' => '',
    'required' => false,
    'value' => null,
])

<div class="flex flex-col gap-1">
    @if ($label)
        <label class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</label>
    @endif
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'w-full px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:border-brand-accent focus:ring-1 focus:ring-brand-accent/30 transition-colors'
        ]) }}
        placeholder="{{ $placeholder }}"
        @if ($required) required @endif
        value="{{ $value ?? old($name) }}"
    >
    @error($name)
        <p class="text-sm text-error">{{ $message }}</p>
    @enderror
</div>
