<?php if (isset($component)) { $__componentOriginal6bad92b5b8d182b2c036e8714f678c56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6bad92b5b8d182b2c036e8714f678c56 = $attributes; } ?>
<?php $component = App\View\Components\Layout\Seller::resolve(['title' => 'Input Retur'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.seller'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Seller::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .ambient-shadow { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
    </style>

    
    <nav aria-label="Breadcrumb" class="flex text-body-sm text-on-surface-variant mb-md">
        <ol class="inline-flex items-center space-x-2">
            <li class="inline-flex items-center">
                <a href="<?php echo e(route('seller.dashboard')); ?>" class="hover:text-primary transition-colors">Dashboard</a>
            </li>
            <li>
                <div class="flex items-center">
                    <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                    <span class="text-primary font-medium">Input Retur</span>
                </div>
            </li>
        </ol>
    </nav>

    
    <div class="mb-lg">
        <h2 class="font-headline-md text-headline-md text-on-surface mb-xs">Input Retur Barang</h2>
        <p class="text-body-md text-on-surface-variant">Ajukan pengembalian barang yang rusak atau tidak sesuai.</p>
    </div>

    
    <div class="bg-surface-container-lowest rounded-xl ambient-shadow p-md md:p-lg max-w-[720px] mx-auto border border-outline-variant/30">
        <form action="<?php echo e(route('seller.returns.store')); ?>" method="POST" class="space-y-lg">
            <?php echo csrf_field(); ?>

            
            <section class="mb-lg">
                <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                    <span class="material-symbols-outlined text-secondary">inventory_2</span>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">1. Pilih Produk</h3>
                </div>
                <?php if (isset($component)) { $__componentOriginalf80305065c9e318433e537a6c6643e16 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf80305065c9e318433e537a6c6643e16 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Select::resolve(['name' => 'variant_id','label' => 'Produk yang Diretur','options' => $sales->map(fn($s) => ['value' => $s->variant_id, 'label' => ($s->variant->product->name ?? '-') . ' - ' . $s->variant->weight_grams . 'g'])->toArray(),'placeholder' => 'Pilih produk dari pembelian sebelumnya...','required' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Select::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf80305065c9e318433e537a6c6643e16)): ?>
<?php $attributes = $__attributesOriginalf80305065c9e318433e537a6c6643e16; ?>
<?php unset($__attributesOriginalf80305065c9e318433e537a6c6643e16); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf80305065c9e318433e537a6c6643e16)): ?>
<?php $component = $__componentOriginalf80305065c9e318433e537a6c6643e16; ?>
<?php unset($__componentOriginalf80305065c9e318433e537a6c6643e16); ?>
<?php endif; ?>
            </section>

            
            <section class="mb-lg">
                <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                    <span class="material-symbols-outlined text-secondary">assignment</span>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">2. Detail Retur</h3>
                </div>
                <div class="space-y-md">
                    <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'quantity','label' => 'Jumlah Retur','type' => 'number','placeholder' => '10','required' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $attributes = $__attributesOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__attributesOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $component = $__componentOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__componentOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
                    <div class="flex flex-col gap-1">
                        <label class="font-label-md text-label-md text-on-surface mb-xs">Alasan Retur</label>
                        <textarea
                            name="reason"
                            rows="4"
                            class="w-full px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:border-accent focus:ring-1 focus:ring-accent/30 transition-colors font-body-sm text-body-sm"
                            placeholder="Jelaskan alasan retur secara detail..."
                            required
                        ></textarea>
                    </div>
                </div>
            </section>

            
            <div class="bg-surface-container-low p-md rounded-lg border border-outline-variant/50 mb-lg">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-accent text-[20px] mt-0.5">info</span>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant mb-1">Perhatian</p>
                        <p class="font-body-sm text-body-sm text-on-surface">Retur akan diverifikasi oleh tim admin. Pastikan barang yang diretur dalam kondisi asli dan belum digunakan.</p>
                    </div>
                </div>
            </div>

            
            <div class="flex justify-end gap-sm">
                <?php if (isset($component)) { $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Button::resolve(['variant' => 'ghost','tag' => 'a'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('seller.dashboard'))]); ?>Batal <?php echo $__env->renderComponent(); ?>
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
<?php $component = App\View\Components\Ui\Button::resolve(['variant' => 'primary','type' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'send','class' => 'text-[18px]'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                    Ajukan Retur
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
        </form>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6bad92b5b8d182b2c036e8714f678c56)): ?>
<?php $attributes = $__attributesOriginal6bad92b5b8d182b2c036e8714f678c56; ?>
<?php unset($__attributesOriginal6bad92b5b8d182b2c036e8714f678c56); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6bad92b5b8d182b2c036e8714f678c56)): ?>
<?php $component = $__componentOriginal6bad92b5b8d182b2c036e8714f678c56; ?>
<?php unset($__componentOriginal6bad92b5b8d182b2c036e8714f678c56); ?>
<?php endif; ?>
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/seller/returns/create.blade.php ENDPATH**/ ?>