@props([
    'label' => null,
    'name' => null,
    'placeholder' => 'Pilih opsi...',
    'options' => [],
    'required' => false,
    'value' => null,
])

<div class="flex flex-col gap-1">
    @if ($label)
        <label class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</label>
    @endif
    <select
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'w-full px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-brand-accent focus:ring-1 focus:ring-brand-accent/30 transition-colors'
        ]) }}
        @if ($required) required @endif
    >
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $value => $label)
            <option value="{{ $value }}" @selected(old($name, $value ?? '') == $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-sm text-error">{{ $message }}</p>
    @enderror
</div>
