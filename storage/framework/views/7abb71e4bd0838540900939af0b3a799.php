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
    <div class="flex h-screen w-full overflow-hidden">
        <div class="bg-brand-dark text-white shadow-xl w-[300px] flex-shrink-0 flex flex-col self-stretch">
            <div class="p-md border-b border-white/10 flex flex-col gap-base">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined text-brand-accent text-[28px]" style="font-family: 'Material Symbols Outlined';">local_cafe</span>
                    <span class="font-headline-md text-headline-md text-white italic">Kopi Miring</span>
                </div>

                <div class="flex items-center gap-sm mt-xs p-base rounded-xl bg-white/5 hover:bg-white/10 transition-colors cursor-pointer">
                    <div class="relative">
                        <img
                            src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(auth()->user()->name)); ?>&background=C8892A&color=fff"
                            alt="<?php echo e(auth()->user()->name); ?>"
                            class="w-12 h-12 rounded-full object-cover border-2 border-brand-accent/50"
                        >
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-brand-dark"></div>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-label-md text-label-md text-white"><?php echo e(auth()->user()->name); ?></span>
                        <span class="font-label-sm text-label-sm text-brand-coral bg-brand-coral/10 px-2 py-0.5 rounded-full mt-1 w-fit border border-brand-coral/20">
                            <?php echo e(auth()->user()->role->label()); ?>

                        </span>
                    </div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto py-sm px-base flex flex-col gap-md custom-scrollbar">
                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Overview</span>
                    <a href="<?php echo e(route('manager.dashboard')); ?>" class="flex items-center gap-sm px-sm py-2 rounded-r-lg transition-colors <?php echo e(request()->routeIs('manager.dashboard') ? 'bg-brand-accent/15 text-brand-accent border-l-4 border-brand-accent' : 'text-white/70 hover:text-white hover:bg-white/5 border-l-4 border-transparent'); ?>">
                        <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">dashboard</span>
                        <span class="font-label-md text-label-md">Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('manager.live-tracking')); ?>" class="flex items-center gap-sm px-sm py-2 rounded-r-lg transition-colors <?php echo e(request()->routeIs('manager.live-tracking') ? 'bg-brand-accent/15 text-brand-accent border-l-4 border-brand-accent' : 'text-white/70 hover:text-white hover:bg-white/5 border-l-4 border-transparent'); ?>">
                        <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">map</span>
                        <span class="font-label-md text-label-md">Live Sales Tracking</span>
                    </a>
                </div>

                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Keuangan</span>
                    <a href="<?php echo e(route('manager.reports.financial')); ?>" class="flex items-center gap-sm px-sm py-2 rounded-r-lg transition-colors <?php echo e(request()->routeIs('manager.reports.financial') ? 'bg-brand-accent/15 text-brand-accent border-l-4 border-brand-accent' : 'text-white/70 hover:text-white hover:bg-white/5 border-l-4 border-transparent'); ?>">
                        <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">monitoring</span>
                        <span class="font-label-md text-label-md">Laporan Keuangan</span>
                    </a>
                </div>

                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Penjualan</span>
                    <a href="<?php echo e(route('manager.reports.sellers')); ?>" class="flex items-center gap-sm px-sm py-2 rounded-r-lg transition-colors <?php echo e(request()->routeIs('manager.reports.sellers') ? 'bg-brand-accent/15 text-brand-accent border-l-4 border-brand-accent' : 'text-white/70 hover:text-white hover:bg-white/5 border-l-4 border-transparent'); ?>">
                        <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">trending_up</span>
                        <span class="font-label-md text-label-md">Performa Seller</span>
                    </a>
                </div>

                <div class="flex flex-col gap-xs pb-md">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Sistem</span>
                    <a href="<?php echo e(route('manager.audit-log')); ?>" class="flex items-center gap-sm px-sm py-2 rounded-r-lg transition-colors <?php echo e(request()->routeIs('manager.audit-log') ? 'bg-brand-accent/15 text-brand-accent border-l-4 border-brand-accent' : 'text-white/70 hover:text-white hover:bg-white/5 border-l-4 border-transparent'); ?>">
                        <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">history</span>
                        <span class="font-label-md text-label-md">Audit Log</span>
                    </a>
                </div>
            </nav>

            <div class="mt-auto p-base border-t border-white/10 bg-black/20">
                <a href="#" onclick="alert('Fitur Pengaturan sedang dalam tahap pengembangan.')" class="flex items-center gap-sm px-sm py-2 rounded-lg text-white/70 hover:text-white hover:bg-white/5 transition-colors group">
                    <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">settings</span>
                    <span class="font-label-md text-label-md">Pengaturan</span>
                </a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="flex items-center gap-sm px-sm py-2 rounded-lg text-error hover:bg-error/10 transition-colors w-full mt-xs">
                        <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">logout</span>
                        <span class="font-label-md text-label-md">Keluar</span>
                    </button>
                </form>
            </div>
        </div>

        <main class="flex-1 flex flex-col h-full bg-surface-bright overflow-hidden">
            <header class="h-16 border-b border-outline-variant/30 flex items-center px-md justify-between bg-surface/50 backdrop-blur-sm">
                <h1 class="font-headline-md text-headline-md text-primary"><?php echo e($title ?? 'Dashboard'); ?></h1>
                <div class="flex items-center gap-sm">
                    <button class="p-2 rounded-full hover:bg-surface-variant transition-colors text-on-surface-variant">
                        <span class="material-symbols-outlined" style="font-family: 'Material Symbols Outlined';">search</span>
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

            <div class="flex-1 overflow-auto p-md">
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
<?php /**PATH C:\Users\ghali\.gemini\antigravity\scratch\sales_kopi\resources\views/layouts/manager.blade.php ENDPATH**/ ?>