<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'hover' => false,
    'padding' => 'md',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'hover' => false,
    'padding' => 'md',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
$paddingClasses = match ($padding) {
    'none' => '',
    'sm' => 'p-3',
    'md' => 'p-4',
    'lg' => 'p-6',
    default => 'p-4',
};

$hoverClasses = $hover ? 'hover:shadow-level-2 transition-shadow' : '';
?>

<div <?php echo e($attributes->merge(['class' => "bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/20 {$paddingClasses} {$hoverClasses}"])); ?>>
    <?php echo e($slot); ?>

</div>
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/components/card.blade.php ENDPATH**/ ?>