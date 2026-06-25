<?php if (isset($component)) { $__componentOriginal6bad92b5b8d182b2c036e8714f678c56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6bad92b5b8d182b2c036e8714f678c56 = $attributes; } ?>
<?php $component = App\View\Components\Layout\Seller::resolve(['title' => 'Serah Terima Produksi'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.seller'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Seller::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .shadow-level-1 { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .shadow-level-2 { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
    </style>

    
    <div class="mb-lg">
        <h2 class="font-headline-md text-headline-md text-primary mb-2">Serah Terima Produksi</h2>
        <p class="font-body-sm text-on-surface-variant">Kelola penerimaan batch produksi dari tim produksi</p>
    </div>

    
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 p-md mb-lg">
        <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
            <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1;">inventory</span>
            <h3 class="font-headline-sm text-headline-sm text-primary">Batch Produksi Diterima</h3>
        </div>
        <div class="space-y-sm">
            <?php $__empty_1 = true; $__currentLoopData = $receivedBatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-4 rounded-lg border border-outline-variant/30 hover:border-accent/50 hover:bg-surface-container-low/50 transition-all">
                    <div class="flex items-center justify-between mb-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-surface-container rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-secondary">coffee_maker</span>
                            </div>
                            <div>
                                <p class="font-label-md text-label-md text-primary"><?php echo e($batch->variant->product->name ?? '-'); ?></p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo e($batch->variant->weight_grams); ?>g × <?php echo e($batch->quantity); ?></p>
                            </div>
                        </div>
                        <?php if($batch->status->value === 'paid'): ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#e6f4ea] text-[#137333] border border-[#ceead6]">
                                <span class="material-symbols-outlined text-[14px] mr-1">check_circle</span>
                                Selesai
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FEF7E0] text-[#B06000] border border-[#FEEFC3]">
                                <span class="material-symbols-outlined text-[14px] mr-1">schedule</span>
                                Menunggu
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                        <p class="font-body-sm text-body-sm"><?php echo e($batch->sale_date->format('d M Y')); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-outline text-5xl mb-4 block">inventory_2</span>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada batch produksi.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <form action="<?php echo e(route('seller.production.receive.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 p-md">
            <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1;">assignment</span>
                <h3 class="font-headline-sm text-headline-sm text-primary">Catat Serah Terima</h3>
            </div>
            <div class="space-y-md">
                <?php if (isset($component)) { $__componentOriginalf80305065c9e318433e537a6c6643e16 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf80305065c9e318433e537a6c6643e16 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Select::resolve(['name' => 'sale_id','label' => 'Batch','options' => $receivedBatches->pluck('id', 'id')->toArray(),'placeholder' => 'Pilih batch...','required' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'notes','label' => 'Catatan','placeholder' => 'Catatan serah terima...'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
            </div>
            <div class="flex justify-end mt-md">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    Catat Serah Terima
                </button>
            </div>
        </div>
    </form>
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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/seller/production/receive.blade.php ENDPATH**/ ?>