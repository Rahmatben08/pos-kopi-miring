<?php if (isset($component)) { $__componentOriginal37db8b2de7a964b0ad4415cba0f88ee2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal37db8b2de7a964b0ad4415cba0f88ee2 = $attributes; } ?>
<?php $component = App\View\Components\Layout\Manager::resolve(['title' => 'Live Sales Tracking'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.manager'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Manager::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .ambient-shadow-surface { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .ambient-shadow-hover:hover { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }
        .pulse-green { animation: pulse-ring 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite; }
    </style>

    
    <div class="flex justify-between items-center mb-lg">
        <div class="flex items-center gap-md">
            <div>
                <h2 class="font-headline-md text-headline-md text-primary mb-2">Live Sales Command</h2>
                <p class="font-body-sm text-on-surface-variant"><?php echo e(now()->format('d M Y')); ?></p>
            </div>
            <div class="flex items-center gap-xs bg-surface-container px-3 py-1 rounded-full border border-outline-variant">
                <div class="w-2 h-2 rounded-full bg-green-500 pulse-green"></div>
                <span class="font-label-sm text-label-sm text-primary">Live</span>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-md mb-lg">
        <div class="bg-surface p-md rounded-xl ambient-shadow-surface ambient-shadow-hover transition-shadow border border-outline-variant/30">
            <p class="font-label-sm text-label-sm text-on-surface-variant mb-2">Total Hari Ini</p>
            <p class="font-headline-md text-headline-md text-primary">Rp <?php echo e(number_format($totalToday, 0, ',', '.')); ?></p>
        </div>
        <div class="bg-surface p-md rounded-xl ambient-shadow-surface ambient-shadow-hover transition-shadow border border-outline-variant/30">
            <p class="font-label-sm text-label-sm text-on-surface-variant mb-2">Transaksi Hari Ini</p>
            <p class="font-headline-md text-headline-md text-primary"><?php echo e($transactionCount); ?></p>
        </div>
        <div class="bg-surface p-md rounded-xl ambient-shadow-surface ambient-shadow-hover transition-shadow border border-outline-variant/30">
            <p class="font-label-sm text-label-sm text-on-surface-variant mb-2">Rata-rata per Transaksi</p>
            <p class="font-headline-md text-headline-md text-primary">Rp <?php echo e($transactionCount > 0 ? number_format($totalToday / $transactionCount, 0, ',', '.') : 0); ?></p>
        </div>
    </div>

    
    <div class="bg-surface rounded-xl ambient-shadow-surface border border-outline-variant/30">
        <div class="p-md border-b border-outline-variant/50 flex justify-between items-center">
            <h2 class="font-headline-sm text-headline-sm text-primary">Arus Transaksi Langsung</h2>
            <span class="font-label-sm text-label-sm text-on-surface-variant"><?php echo e($todaySales->count()); ?> transaksi</span>
        </div>
        <div class="p-md space-y-sm max-h-[600px] overflow-y-auto">
            <?php $__empty_1 = true; $__currentLoopData = $todaySales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-sm bg-surface-container-low rounded-lg border border-outline-variant/20 flex items-center gap-sm hover:bg-surface-container transition-colors">
                    <div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center text-primary-container shrink-0">
                        <span class="material-symbols-outlined text-[20px]">storefront</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-label-md text-label-md text-primary truncate"><?php echo e($sale->seller->name); ?></p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant truncate"><?php echo e($sale->variant->product->name ?? '-'); ?> • <?php echo e($sale->variant->weight_grams); ?>g</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="font-label-sm text-label-sm text-accent font-bold">+Rp <?php echo e(number_format($sale->total_price, 0, ',', '.')); ?></p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo e($sale->created_at->format('H:i')); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-xl">
                    <span class="material-symbols-outlined text-[48px] text-outline mb-sm block">receipt_long</span>
                    <p class="font-body-md text-body-md text-on-surface-variant">Belum ada penjualan hari ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal37db8b2de7a964b0ad4415cba0f88ee2)): ?>
<?php $attributes = $__attributesOriginal37db8b2de7a964b0ad4415cba0f88ee2; ?>
<?php unset($__attributesOriginal37db8b2de7a964b0ad4415cba0f88ee2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal37db8b2de7a964b0ad4415cba0f88ee2)): ?>
<?php $component = $__componentOriginal37db8b2de7a964b0ad4415cba0f88ee2; ?>
<?php unset($__componentOriginal37db8b2de7a964b0ad4415cba0f88ee2); ?>
<?php endif; ?>
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/manager/live-tracking.blade.php ENDPATH**/ ?>