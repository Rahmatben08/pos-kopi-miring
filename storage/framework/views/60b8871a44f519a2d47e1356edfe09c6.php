<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'tag' => 'a',
    'variant' => 'primary',
    'size' => 'md',
    'type' => null,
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
    'tag' => 'a',
    'variant' => 'primary',
    'size' => 'md',
    'type' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
$actualTag = $tag;
if ($tag === 'a' && !isset($attributes['href']) && $type) {
    $actualTag = 'button';
} elseif ($tag === 'button' && isset($attributes['href'])) {
    $actualTag = 'a';
} elseif ($tag === 'a' && !isset($attributes['href'])) {
    $actualTag = 'button';
}

$classes = match ($variant) {
    'primary' => 'bg-brand-accent text-white hover:bg-brand-accent/90 shadow-level-1',
    'secondary' => 'bg-surface-container-high text-on-surface hover:bg-surface-container-highest',
    'outline' => 'border border-outline text-on-surface hover:bg-surface-container-low',
    'ghost' => 'text-on-surface-variant hover:bg-surface-container-low',
    'danger' => 'bg-error text-on-error hover:bg-error/90',
    'success' => 'bg-success text-white hover:bg-success/90',
    default => 'bg-primary text-on-primary hover:bg-primary/90',
};

$sizeClasses = match ($size) {
    'sm' => 'px-3 py-1.5 text-sm',
    'md' => 'px-4 py-2 text-base',
    'lg' => 'px-6 py-3 text-lg',
    default => 'px-4 py-2 text-base',
};
?>

<<?php echo e($actualTag); ?>

    <?php echo e($attributes->merge([
        'type' => $type,
        'class' => "inline-flex items-center justify-center gap-2 font-label-md rounded-lg transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-brand-accent/50 {$classes} {$sizeClasses}"
    ])); ?>

>
    <?php echo e($slot); ?>

</<?php echo e($actualTag); ?>>
<?php /**PATH /Users/user/Projects/pos-kopi-miring/resources/views/components/ui/button.blade.php ENDPATH**/ ?>