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

unset($__defined_vars); ?>

<?php
$activeClasses = $active
    ? 'text-brand-accent'
    : 'text-on-surface-variant hover:text-on-surface';
?>

<a <?php echo e($attributes->merge(['class' => "flex flex-col items-center gap-0.5 px-3 py-1.5 rounded-xl transition-colors relative {$activeClasses}"])); ?>>
    <?php echo e($slot); ?>

    <?php if($active): ?>
        <span class="absolute -top-0.5 left-1/2 -translate-x-1/2 w-6 h-0.5 rounded-full bg-brand-accent"></span>
    <?php endif; ?>
</a>
<?php /**PATH /Users/user/Projects/pos-kopi-miring/resources/views/components/navigation/bottom-nav-item.blade.php ENDPATH**/ ?>