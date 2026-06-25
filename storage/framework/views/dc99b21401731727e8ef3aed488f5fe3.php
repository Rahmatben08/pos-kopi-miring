<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'default',
    'size' => 'md',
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
    'variant' => 'default',
    'size' => 'md',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
$classes = match ($variant) {
    'default' => 'bg-surface-container text-on-surface-variant border-outline-variant/30',
    'primary' => 'bg-brand-accent/10 text-brand-accent border-brand-accent/30',
    'success' => 'bg-success/10 text-success border-success/30',
    'warning' => 'bg-warning/10 text-warning border-warning/30',
    'error' => 'bg-error/10 text-error border-error/30',
};

$sizeClasses = match ($size) {
    'sm' => 'px-2 py-0.5 text-xs',
    'md' => 'px-2.5 py-1 text-sm',
    'lg' => 'px-3 py-1.5 text-base',
};
?>

<span <?php echo e($attributes->merge(['class' => "inline-flex items-center font-label-sm rounded-full border {$classes} {$sizeClasses}"])); ?>>
    <?php echo e($slot); ?>

</span>
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/components/ui/badge.blade.php ENDPATH**/ ?>