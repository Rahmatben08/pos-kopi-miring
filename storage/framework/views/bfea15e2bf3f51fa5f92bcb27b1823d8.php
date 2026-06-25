<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'active' => false,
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
    'active' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
$activeClasses = $active
    ? 'bg-brand-accent/10 text-brand-accent border-brand-accent'
    : 'text-on-surface-variant hover:bg-surface-container border-transparent';
?>

<a <?php echo e($attributes->merge(['class' => "flex items-center gap-sm px-sm py-2 font-label-md text-label-md rounded-lg transition-colors border-l-4 {$activeClasses}"])); ?>>
    <?php echo e($slot); ?>

</a>
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/components/navigation/sidebar-seller-item.blade.php ENDPATH**/ ?>