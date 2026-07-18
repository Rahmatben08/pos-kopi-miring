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
    <div class="flex flex-col min-h-screen">
        <header class="bg-surface-container-lowest border-b border-outline-variant/20 sticky top-0 z-40">
            <div class="max-w-container-max mx-auto px-md h-16 flex items-center justify-between">
                <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-sm">
                    <span class="material-symbols-outlined text-brand-accent text-[28px]" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                    <span class="font-headline-sm text-headline-sm text-primary">Kopi Miring</span>
                </a>

                <nav class="hidden md:flex items-center gap-md">
                    <a href="<?php echo e(route('home')); ?>" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Beranda</a>
                    <a href="<?php echo e(route('catalog')); ?>" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Katalog</a>
                    <a href="<?php echo e(route('about')); ?>" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Tentang</a>
                    <a href="<?php echo e(route('contact')); ?>" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Kontak</a>
                </nav>

                <div class="flex items-center gap-sm">
                    <?php if(auth()->guard()->check()): ?>
                        <?php
                            $dashboardRoute = match (true) {
                                auth()->user()->isSuperAdmin() => route('admin.dashboard'),
                                auth()->user()->isAdmin() => route('admin.dashboard'),
                                auth()->user()->isManager() => route('manager.dashboard'),
                                auth()->user()->isSeller() => route('seller.dashboard'),
                                auth()->user()->isProduksi() => route('production.dashboard'),
                                default => route('home'),
                            };
                        ?>
                        <?php if($dashboardRoute !== route('home')): ?>
                            <?php if (isset($component)) { $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Button::resolve(['tag' => 'a','variant' => 'primary','size' => 'sm'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($dashboardRoute)]); ?>Dashboard <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $attributes = $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $component = $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
                        <?php endif; ?>
                        <form method="POST" action="<?php echo e(route('logout') ?? '/logout'); ?>" class="inline">
                            <?php echo csrf_field(); ?>
                            <?php if (isset($component)) { $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Button::resolve(['tag' => 'button','type' => 'submit','variant' => 'outline','size' => 'sm'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Keluar <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $attributes = $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $component = $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
                        </form>
                    <?php else: ?>
                        <?php if (isset($component)) { $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Button::resolve(['tag' => 'a','variant' => 'outline','size' => 'sm'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('login'))]); ?>Masuk <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $attributes = $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $component = $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Button::resolve(['tag' => 'a','variant' => 'primary','size' => 'sm'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('register'))]); ?>Daftar <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $attributes = $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $component = $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <main class="flex-1">
            <?php echo e($slot); ?>

        </main>

        <footer class="bg-primary text-white mt-xl">
            <div class="max-w-container-max mx-auto px-md py-lg">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-md">
                    <div>
                        <div class="flex items-center gap-sm mb-sm">
                            <span class="material-symbols-outlined text-brand-accent text-[24px]" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                            <span class="font-headline-sm text-headline-sm">Kopi Miring</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-white/70">Menghubungkan petani kopi Indonesia dengan dunia.</p>
                    </div>
                    <div>
                        <h4 class="font-label-md text-label-md mb-sm">Navigasi</h4>
                        <ul class="space-y-xs">
                            <li><a href="<?php echo e(route('home')); ?>" class="font-body-sm text-body-sm text-white/70 hover:text-white">Beranda</a></li>
                            <li><a href="<?php echo e(route('catalog')); ?>" class="font-body-sm text-body-sm text-white/70 hover:text-white">Katalog</a></li>
                            <li><a href="<?php echo e(route('about')); ?>" class="font-body-sm text-body-sm text-white/70 hover:text-white">Tentang Kami</a></li>
                            <li><a href="<?php echo e(route('contact')); ?>" class="font-body-sm text-body-sm text-white/70 hover:text-white">Kontak</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-label-md text-label-md mb-sm">Akun</h4>
                        <ul class="space-y-xs">
                            <li><a href="<?php echo e(route('login')); ?>" class="font-body-sm text-body-sm text-white/70 hover:text-white">Masuk</a></li>
                            <li><a href="<?php echo e(route('register')); ?>" class="font-body-sm text-body-sm text-white/70 hover:text-white">Daftar Seller</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-label-md text-label-md mb-sm">Kontak</h4>
                        <ul class="space-y-xs">
                            <li class="font-body-sm text-body-sm text-white/70">info@kopimiring.id</li>
                            <li class="font-body-sm text-body-sm text-white/70">+62 812-3456-7890</li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-white/10 mt-md pt-md text-center">
                    <p class="font-body-sm text-body-sm text-white/50">&copy; <?php echo e(date('Y')); ?> Kopi Miring. All rights reserved.</p>
                </div>
            </div>
        </footer>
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
<?php /**PATH /Users/user/Projects/pos-kopi-miring/resources/views/layouts/public.blade.php ENDPATH**/ ?>