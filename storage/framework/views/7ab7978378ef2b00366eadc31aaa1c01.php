<?php if (isset($component)) { $__componentOriginal1379e4d4964fcbb6b7d71a5929b76043 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1379e4d4964fcbb6b7d71a5929b76043 = $attributes; } ?>
<?php $component = App\View\Components\Layout\PublicLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.public'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\PublicLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Beranda']); ?>
    <section class="bg-primary text-white py-xl">
        <div class="max-w-container-max mx-auto px-md">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-lg items-center">
                <div>
                    <h1 class="font-display-lg text-display-lg text-white mb-md">
                        Secangkir <span class="text-brand-accent">Cerita</span>, Secangkir Kopi
                    </h1>
                    <p class="font-body-lg text-body-lg text-white/80 mb-lg">
                        Menghubungkan petani kopi nusantara dengan para penikmat kopi di seluruh Indonesia. Kopi berkualitas langsung dari sumbernya.
                    </p>
                    <div class="flex gap-sm">
                        <?php if (isset($component)) { $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Button::resolve(['tag' => 'a','variant' => 'primary','size' => 'lg'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('catalog'))]); ?>
                            <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'shopping_bag','class' => 'text-[20px]','filled' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            Jelajahi Katalog
                         <?php echo $__env->renderComponent(); ?>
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
<?php $component = App\View\Components\Ui\Button::resolve(['tag' => 'a','variant' => 'outline','size' => 'lg'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('register')),'class' => '!border-white/30 !text-white hover:!bg-white/10']); ?>
                            Daftar Seller
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $attributes = $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $component = $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
                    </div>
                </div>
                <div class="hidden lg:flex justify-center">
                    <div class="w-80 h-80 rounded-full bg-brand-accent/20 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[120px] text-brand-accent" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-xl bg-surface">
        <div class="max-w-container-max mx-auto px-md">
            <div class="text-center mb-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-sm">Cara Kerja Kami</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Tiga langkah sederhana untuk menikmati kopi terbaik</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
                <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve(['padding' => 'lg'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center']); ?>
                    <div class="w-16 h-16 rounded-full bg-brand-accent/10 flex items-center justify-center mx-auto mb-md">
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'coffee_maker','class' => 'text-[32px] text-brand-accent','filled' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-sm">Pilih Kopi</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Jelajahi berbagai varian kopi pilihan dari seluruh nusantara</p>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve(['padding' => 'lg'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center']); ?>
                    <div class="w-16 h-16 rounded-full bg-brand-accent/10 flex items-center justify-center mx-auto mb-md">
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'local_shipping','class' => 'text-[32px] text-brand-accent','filled' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-sm">Pengiriman Cepat</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Kopi dikirim langsung dari roastery ke tangan Anda</p>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve(['padding' => 'lg'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center']); ?>
                    <div class="w-16 h-16 rounded-full bg-brand-accent/10 flex items-center justify-center mx-auto mb-md">
                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'emoji_food_beverage','class' => 'text-[32px] text-brand-accent','filled' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-sm">Nikmati Kopi</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Rasakan cita rasa autentik kopi Indonesia berkualitas</p>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
            </div>
        </div>
    </section>

    <section class="py-xl bg-surface-container-low">
        <div class="max-w-container-max mx-auto px-md">
            <div class="text-center mb-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-sm">Produk Unggulan</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Kopi pilihan terbaik kami</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-md">
                <?php $__empty_1 = true; $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve(['hover' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                        <div class="aspect-square bg-surface-container rounded-lg mb-sm flex items-center justify-center overflow-hidden">
                            <?php if($product->primaryImage): ?>
                                <img src="<?php echo e(Storage::url($product->primaryImage->path)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span class="material-symbols-outlined text-[64px] text-outline" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-xs"><?php echo e($product->name); ?></h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mb-sm"><?php echo e($product->origin ?? 'Indonesia'); ?></p>
                        <?php if($product->variants->isNotEmpty()): ?>
                            <p class="font-label-md text-label-md text-brand-accent">
                                Rp <?php echo e(number_format($product->variants->min('selling_price'), 0, ',', '.')); ?> - Rp <?php echo e(number_format($product->variants->max('selling_price'), 0, ',', '.')); ?>

                            </p>
                        <?php endif; ?>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full text-center py-lg">
                        <p class="font-body-md text-body-md text-on-surface-variant">Belum ada produk tersedia.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="text-center mt-lg">
                <?php if (isset($component)) { $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Button::resolve(['tag' => 'a','variant' => 'outline'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('catalog'))]); ?>
                    Lihat Semua Produk
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'arrow_forward','class' => 'text-[16px]'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $attributes = $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $component = $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
            </div>
        </div>
    </section>

    <section class="py-xl bg-surface">
        <div class="max-w-container-max mx-auto px-md">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-md text-center">
                <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve(['padding' => 'md'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <p class="font-display-lg-mobile text-display-lg-mobile text-brand-accent">50+</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Petani Kopi</p>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve(['padding' => 'md'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <p class="font-display-lg-mobile text-display-lg-mobile text-brand-accent">100+</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Varian Kopi</p>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve(['padding' => 'md'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <p class="font-display-lg-mobile text-display-lg-mobile text-brand-accent">500+</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Seller Aktif</p>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve(['padding' => 'md'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <p class="font-display-lg-mobile text-display-lg-mobile text-brand-accent">10K+</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Pelanggan</p>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
            </div>
        </div>
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1379e4d4964fcbb6b7d71a5929b76043)): ?>
<?php $attributes = $__attributesOriginal1379e4d4964fcbb6b7d71a5929b76043; ?>
<?php unset($__attributesOriginal1379e4d4964fcbb6b7d71a5929b76043); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1379e4d4964fcbb6b7d71a5929b76043)): ?>
<?php $component = $__componentOriginal1379e4d4964fcbb6b7d71a5929b76043; ?>
<?php unset($__componentOriginal1379e4d4964fcbb6b7d71a5929b76043); ?>
<?php endif; ?>
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/public/home.blade.php ENDPATH**/ ?>