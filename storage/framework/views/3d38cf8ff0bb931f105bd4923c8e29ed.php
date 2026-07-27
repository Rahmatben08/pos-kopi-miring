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

unset($__defined_vars); ?>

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
    <div class="flex h-screen w-full overflow-hidden relative z-0" x-data="{ sidebarOpen: false }">
        
        <div class="absolute inset-0 z-[-1] bg-[#fffcf9] pointer-events-none overflow-hidden">
            <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[60%] bg-brand-accent/15 blur-[120px] rounded-full"></div>
            <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[60%] bg-brand-coral/10 blur-[120px] rounded-full"></div>
        </div>

        
        <div x-show="sidebarOpen" x-cloak
             class="fixed inset-0 z-20 bg-black/50 xl:hidden"
             @click="sidebarOpen = false"
             x-transition:enter="transition-opacity ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
        </div>

        
        <div class="print:hidden fixed xl:relative z-30 h-full transition-all duration-300"
             :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
             x-cloak>
            <?php if (isset($component)) { $__componentOriginala21a927965f7266579137f28f81dddef = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala21a927965f7266579137f28f81dddef = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdmin::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdmin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Overview</span>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.dashboard')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.dashboard'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'dashboard','class' => 'text-[20px]','filled' => request()->routeIs('admin.dashboard')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Dashboard</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.notifications')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.notifications.index'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'notifications','class' => 'text-[20px]','filled' => request()->routeIs('admin.notifications')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Notifikasi</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                </div>

                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Keuangan</span>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.sales.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.sales.index'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'account_balance','class' => 'text-[20px]','filled' => request()->routeIs('admin.sales.verify')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Verifikasi Transfer</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.payments.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.payments.index'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'receipt_long','class' => 'text-[20px]','filled' => request()->routeIs('admin.payments.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Kelola Tagihan</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.reports.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.reports.financial'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'monitoring','class' => 'text-[20px]','filled' => request()->routeIs('admin.reports.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Laporan Keuangan</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                </div>

                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Stok & Distribusi</span>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.stock.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.stock.index'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'inventory_2','class' => 'text-[20px]','filled' => request()->routeIs('admin.stock.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Stok Gudang</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.orders.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.orders.create'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'assignment','class' => 'text-[20px]','filled' => request()->routeIs('admin.orders.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Surat Order</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                </div>

                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Retur & Penggantian</span>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.returns.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.returns.index'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'assignment_return','class' => 'text-[20px]','filled' => request()->routeIs('admin.returns.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Verifikasi Retur</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.production.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.production.replacement'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'cached','class' => 'text-[20px]','filled' => request()->routeIs('admin.production.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Kopi Pengganti</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                </div>

                
                <?php if(auth()->user()->isSuperAdmin()): ?>
                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Master Data</span>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.products.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.products.index'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'inventory','class' => 'text-[20px]','filled' => request()->routeIs('admin.products.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Produk</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.users.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.users.index'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'group','class' => 'text-[20px]','filled' => request()->routeIs('admin.users.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">User</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.sellers.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.sellers.pending'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'person_add','class' => 'text-[20px]','filled' => request()->routeIs('admin.sellers.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Pendaftaran Seller</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                </div>
                <?php endif; ?>

                
                <?php if(auth()->user()->isSuperAdmin()): ?>
                <div class="flex flex-col gap-xs pb-md">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Sistem</span>
                    <?php if (isset($component)) { $__componentOriginala72d9dc1951182ab11dfb61f009c450e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala72d9dc1951182ab11dfb61f009c450e = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminItem::resolve(['active' => request()->routeIs('admin.audit-log.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.audit-log.index'))]); ?>
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'history','class' => 'text-[20px]','filled' => request()->routeIs('admin.audit-log.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <span class="font-label-md text-label-md">Audit Log</span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $attributes = $__attributesOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__attributesOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala72d9dc1951182ab11dfb61f009c450e)): ?>
<?php $component = $__componentOriginala72d9dc1951182ab11dfb61f009c450e; ?>
<?php unset($__componentOriginala72d9dc1951182ab11dfb61f009c450e); ?>
<?php endif; ?>
                </div>
                <?php endif; ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala21a927965f7266579137f28f81dddef)): ?>
<?php $attributes = $__attributesOriginala21a927965f7266579137f28f81dddef; ?>
<?php unset($__attributesOriginala21a927965f7266579137f28f81dddef); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala21a927965f7266579137f28f81dddef)): ?>
<?php $component = $__componentOriginala21a927965f7266579137f28f81dddef; ?>
<?php unset($__componentOriginala21a927965f7266579137f28f81dddef); ?>
<?php endif; ?>
        </div>

        <main class="flex-1 flex flex-col h-full bg-transparent overflow-hidden animate-page-enter relative z-10 print:overflow-visible print:bg-white">
            <header class="print:hidden h-16 border-b border-outline-variant/30 flex items-center px-md justify-between bg-surface/50 backdrop-blur-sm">
                <div class="flex items-center gap-sm min-w-0">
                    <h1 class="font-headline-md text-headline-md text-primary truncate"><?php echo e($title ?? 'Dashboard'); ?></h1>
                </div>
                <div class="flex items-center gap-sm flex-shrink-0">
                    <button class="p-2 rounded-full hover:bg-surface-variant transition-colors text-on-surface-variant">
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'search'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    <?php if (isset($component)) { $__componentOriginalb82bd1d0cfc0448a31ab7e9ecbefc529 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb82bd1d0cfc0448a31ab7e9ecbefc529 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navigation.notification-bell','data' => ['href' => route('admin.notifications.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.notification-bell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.notifications.index'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb82bd1d0cfc0448a31ab7e9ecbefc529)): ?>
<?php $attributes = $__attributesOriginalb82bd1d0cfc0448a31ab7e9ecbefc529; ?>
<?php unset($__attributesOriginalb82bd1d0cfc0448a31ab7e9ecbefc529); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb82bd1d0cfc0448a31ab7e9ecbefc529)): ?>
<?php $component = $__componentOriginalb82bd1d0cfc0448a31ab7e9ecbefc529; ?>
<?php unset($__componentOriginalb82bd1d0cfc0448a31ab7e9ecbefc529); ?>
<?php endif; ?>
                </div>
            </header>

            <div class="flex-1 overflow-auto print:overflow-visible print:p-0 p-md pb-24 xl:pb-md">
                <?php if(session('success')): ?>
                    <?php if (isset($component)) { $__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Alert::resolve(['variant' => 'success','dismissible' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Alert::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-md']); ?>
                        <?php echo e(session('success')); ?>

                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3)): ?>
<?php $attributes = $__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3; ?>
<?php unset($__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3)): ?>
<?php $component = $__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3; ?>
<?php unset($__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3); ?>
<?php endif; ?>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <?php if (isset($component)) { $__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Alert::resolve(['variant' => 'error','dismissible' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Alert::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-md']); ?>
                        <?php echo e(session('error')); ?>

                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3)): ?>
<?php $attributes = $__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3; ?>
<?php unset($__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3)): ?>
<?php $component = $__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3; ?>
<?php unset($__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3); ?>
<?php endif; ?>
                <?php endif; ?>
                <?php if($errors->any()): ?>
                    <?php if (isset($component)) { $__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Alert::resolve(['variant' => 'error','title' => 'Ada kesalahan','dismissible' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Alert::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-md']); ?>
                        <ul class="list-disc pl-5">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3)): ?>
<?php $attributes = $__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3; ?>
<?php unset($__attributesOriginal024700bb3b1afbadbf97b6cf5efa18f3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3)): ?>
<?php $component = $__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3; ?>
<?php unset($__componentOriginal024700bb3b1afbadbf97b6cf5efa18f3); ?>
<?php endif; ?>
                <?php endif; ?>

                <?php echo e($slot); ?>

            </div>
        </main>

        
        <nav class="xl:hidden fixed bottom-0 left-0 right-0 bg-surface/90 backdrop-blur-xl border-t border-outline-variant/20 z-40 safe-area-bottom shadow-[0_-4px_20px_rgba(0,0,0,0.06)]">
            <div class="flex items-center justify-around pt-1 pb-1.5">
                <?php if (isset($component)) { $__componentOriginalf39fe6436cea2738128fdf3a0bee11d4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf39fe6436cea2738128fdf3a0bee11d4 = $attributes; } ?>
<?php $component = App\View\Components\Navigation\BottomNavItem::resolve(['active' => request()->routeIs('admin.dashboard')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.bottom-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\BottomNavItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.dashboard'))]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'dashboard','class' => 'text-[22px]','filled' => request()->routeIs('admin.dashboard')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    <span class="text-[10px] font-label-sm">Dashboard</span>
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
<?php $component = App\View\Components\Navigation\BottomNavItem::resolve(['active' => request()->routeIs('admin.sales.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.bottom-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\BottomNavItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.sales.index'))]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'account_balance','class' => 'text-[22px]','filled' => request()->routeIs('admin.sales.verify')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    <span class="text-[10px] font-label-sm">Verifikasi</span>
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
<?php $component = App\View\Components\Navigation\BottomNavItem::resolve(['active' => request()->routeIs('admin.stock.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.bottom-nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\BottomNavItem::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.stock.index'))]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'inventory_2','class' => 'text-[22px]','filled' => request()->routeIs('admin.stock.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    <span class="text-[10px] font-label-sm">Stok</span>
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
                <button @click="sidebarOpen = true" class="flex flex-col items-center gap-0.5 px-3 py-1.5 rounded-xl transition-colors text-on-surface-variant hover:text-on-surface relative">
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'menu','class' => 'text-[22px]'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    <span class="text-[10px] font-label-sm">Menu</span>
                </button>
            </div>
        </nav>
    </div>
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
<?php /**PATH /Users/user/Projects/pos-kopi-miring/resources/views/layouts/admin.blade.php ENDPATH**/ ?>