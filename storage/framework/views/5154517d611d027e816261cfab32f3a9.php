<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => null,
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
    'title' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if (isset($component)) { $__componentOriginalb7525b59235158e2c939d7bda8e304ae = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb7525b59235158e2c939d7bda8e304ae = $attributes; } ?>
<?php $component = App\View\Components\Layout\Guest::resolve(['title' => $title] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.guest'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Guest::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="flex h-screen w-full overflow-hidden">
        <aside class="w-[256px] h-full flex-shrink-0 flex flex-col bg-primary-container text-white shadow-xl">
            <div class="p-md border-b border-white/10">
                <a href="<?php echo e(route('seller.dashboard')); ?>" class="flex items-center gap-sm">
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'local_cafe','filled' => true,'class' => 'text-[28px] text-brand-accent'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                    <span class="font-headline-sm text-headline-sm text-white tracking-tight">Kopi Miring</span>
                </a>
                <div class="flex items-center gap-sm mt-sm p-base rounded-xl bg-white/5">
                    <img
                        src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(auth()->user()->name)); ?>&background=C8892A&color=fff"
                        alt="<?php echo e(auth()->user()->name); ?>"
                        class="w-10 h-10 rounded-full object-cover"
                    >
                    <div class="flex flex-col">
                        <span class="font-label-md text-label-md text-white"><?php echo e(auth()->user()->name); ?></span>
                        <span class="font-label-sm text-label-sm text-brand-accent">Seller</span>
                    </div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto py-sm px-base flex flex-col gap-xs custom-scrollbar">
                <?php if (isset($component)) { $__componentOriginalca9c79607d86ba304b7a60dff86f2eef = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarSellerItem::resolve(['active' => request()->routeIs('seller.dashboard')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-seller-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarSellerItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.dashboard'))]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'dashboard','class' => 'text-[20px]','filled' => request()->routeIs('seller.dashboard')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                    <span>Dashboard</span>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $attributes = $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $component = $__componentOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalca9c79607d86ba304b7a60dff86f2eef = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarSellerItem::resolve(['active' => request()->routeIs('seller.sales.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-seller-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarSellerItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.sales.create'))]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'add_shopping_cart','class' => 'text-[20px]','filled' => request()->routeIs('seller.sales.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                    <span>Input Penjualan</span>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $attributes = $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $component = $__componentOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalca9c79607d86ba304b7a60dff86f2eef = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarSellerItem::resolve(['active' => request()->routeIs('seller.sales.history')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-seller-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarSellerItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.sales.history'))]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'history','class' => 'text-[20px]','filled' => request()->routeIs('seller.sales.history')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                    <span>Riwayat Penjualan</span>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $attributes = $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $component = $__componentOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalca9c79607d86ba304b7a60dff86f2eef = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarSellerItem::resolve(['active' => request()->routeIs('seller.stock.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-seller-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarSellerItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.stock.index'))]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'inventory_2','class' => 'text-[20px]','filled' => request()->routeIs('seller.stock.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                    <span>Stok Etalase</span>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $attributes = $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $component = $__componentOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalca9c79607d86ba304b7a60dff86f2eef = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarSellerItem::resolve(['active' => request()->routeIs('seller.returns.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-seller-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarSellerItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.returns.create'))]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'assignment_return','class' => 'text-[20px]','filled' => request()->routeIs('seller.returns.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                    <span>Input Retur</span>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $attributes = $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $component = $__componentOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalca9c79607d86ba304b7a60dff86f2eef = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarSellerItem::resolve(['active' => request()->routeIs('seller.payments.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-seller-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarSellerItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.payments.index'))]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'payments','class' => 'text-[20px]','filled' => request()->routeIs('seller.payments.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                    <span>Tagihan</span>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $attributes = $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $component = $__componentOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalca9c79607d86ba304b7a60dff86f2eef = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarSellerItem::resolve(['active' => request()->routeIs('seller.profile.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-seller-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarSellerItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.profile.edit'))]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'store','class' => 'text-[20px]','filled' => request()->routeIs('seller.profile.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                    <span>Profil Toko</span>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $attributes = $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $component = $__componentOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalca9c79607d86ba304b7a60dff86f2eef = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarSellerItem::resolve(['active' => request()->routeIs('seller.evaluation')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-seller-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarSellerItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.evaluation'))]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'assessment','class' => 'text-[20px]','filled' => request()->routeIs('seller.evaluation')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                    <span>Evaluasi</span>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $attributes = $__attributesOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__attributesOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef)): ?>
<?php $component = $__componentOriginalca9c79607d86ba304b7a60dff86f2eef; ?>
<?php unset($__componentOriginalca9c79607d86ba304b7a60dff86f2eef); ?>
<?php endif; ?>
            </nav>

            <div class="p-base border-t border-white/10">
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="flex items-center gap-sm px-sm py-2 rounded-lg text-white/70 hover:text-white hover:bg-white/5 transition-colors w-full">
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'logout','class' => 'text-[20px]'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                        <span class="font-label-md text-label-md">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-full bg-surface-bright overflow-hidden">
            <header class="h-16 border-b border-outline-variant/30 flex items-center px-md justify-between bg-surface/50 backdrop-blur-sm">
                <h1 class="font-headline-md text-headline-md text-primary"><?php echo e($title ?? 'Dashboard'); ?></h1>
                <div class="flex items-center gap-sm">
                    <button class="p-2 rounded-full hover:bg-surface-variant transition-colors text-on-surface-variant">
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'notifications'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                    </button>
                </div>
            </header>

            <div class="flex-1 overflow-auto p-md pb-24">
                <?php echo e($slot); ?>

            </div>
        </main>
    </div>

    <nav class="fixed bottom-0 left-0 right-0 bg-surface-container-lowest border-t border-outline-variant/30 md:hidden z-40">
        <div class="flex items-center justify-around py-2">
            <?php if (isset($component)) { $__componentOriginalf39fe6436cea2738128fdf3a0bee11d4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4 = $attributes; } ?>
<?php $component = App\View\Components\Navigation\BottomNavItem::resolve(['active' => request()->routeIs('seller.dashboard')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.bottom-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\BottomNavItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.dashboard'))]); ?>
                <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'dashboard','class' => 'text-[20px]'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                <span class="text-[10px]">Dashboard</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4)): ?>
<?php $attributes = $__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4; ?>
<?php unset($__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf39fe6436cea2738128fdf3a0bee11d4)): ?>
<?php $component = $__componentOriginalf39fe6436cea2738128fdf3a0bee11d4; ?>
<?php unset($__componentOriginalf39fe6436cea2738128fdf3a0bee11d4); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginalf39fe6436cea2738128fdf3a0bee11d4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4 = $attributes; } ?>
<?php $component = App\View\Components\Navigation\BottomNavItem::resolve(['active' => request()->routeIs('seller.sales.create')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.bottom-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\BottomNavItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.sales.create'))]); ?>
                <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'add_shopping_cart','class' => 'text-[20px]'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                <span class="text-[10px]">Jual</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4)): ?>
<?php $attributes = $__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4; ?>
<?php unset($__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf39fe6436cea2738128fdf3a0bee11d4)): ?>
<?php $component = $__componentOriginalf39fe6436cea2738128fdf3a0bee11d4; ?>
<?php unset($__componentOriginalf39fe6436cea2738128fdf3a0bee11d4); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginalf39fe6436cea2738128fdf3a0bee11d4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4 = $attributes; } ?>
<?php $component = App\View\Components\Navigation\BottomNavItem::resolve(['active' => request()->routeIs('seller.stock.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.bottom-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\BottomNavItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.stock.index'))]); ?>
                <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'inventory_2','class' => 'text-[20px]'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                <span class="text-[10px]">Stok</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4)): ?>
<?php $attributes = $__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4; ?>
<?php unset($__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf39fe6436cea2738128fdf3a0bee11d4)): ?>
<?php $component = $__componentOriginalf39fe6436cea2738128fdf3a0bee11d4; ?>
<?php unset($__componentOriginalf39fe6436cea2738128fdf3a0bee11d4); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginalf39fe6436cea2738128fdf3a0bee11d4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4 = $attributes; } ?>
<?php $component = App\View\Components\Navigation\BottomNavItem::resolve(['active' => request()->routeIs('seller.profile.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.bottom-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\BottomNavItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.profile.edit'))]); ?>
                <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'person','class' => 'text-[20px]'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                <span class="text-[10px]">Profil</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4)): ?>
<?php $attributes = $__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4; ?>
<?php unset($__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf39fe6436cea2738128fdf3a0bee11d4)): ?>
<?php $component = $__componentOriginalf39fe6436cea2738128fdf3a0bee11d4; ?>
<?php unset($__componentOriginalf39fe6436cea2738128fdf3a0bee11d4); ?>
<?php endif; ?>
        </div>
    </nav>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb7525b59235158e2c939d7bda8e304ae)): ?>
<?php $attributes = $__attributesOriginalb7525b59235158e2c939d7bda8e304ae; ?>
<?php unset($__attributesOriginalb7525b59235158e2c939d7bda8e304ae); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb7525b59235158e2c939d7bda8e304ae)): ?>
<?php $component = $__componentOriginalb7525b59235158e2c939d7bda8e304ae; ?>
<?php unset($__componentOriginalb7525b59235158e2c939d7bda8e304ae); ?>
<?php endif; ?>
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/layouts/seller.blade.php ENDPATH**/ ?>