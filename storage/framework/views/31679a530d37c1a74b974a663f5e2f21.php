<?php if (isset($component)) { $__componentOriginal6bad92b5b8d182b2c036e8714f678c56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6bad92b5b8d182b2c036e8714f678c56 = $attributes; } ?>
<?php $component = App\View\Components\Layout\Seller::resolve(['title' => 'Evaluasi Kinerja'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.seller'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Seller::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .shadow-level-1 {
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
        .shadow-level-2 {
            box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12);
        }
    </style>

    
    <div class="mb-lg">
        <h2 class="font-headline-md text-headline-md text-primary mb-2">Evaluasi Kinerja Toko</h2>
        <p class="font-body-sm text-on-surface-variant">Tinjauan komprehensif performa penjualan Anda</p>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-md mb-lg">
        <div class="glass-card p-6 rounded-xl shadow-level-1 hover:shadow-level-2 transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-accent/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-accent text-[24px]" style="font-variation-settings: 'FILL' 1;">payments</span>
                </div>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Pendapatan Bulan Ini</p>
            <p class="font-headline-sm text-headline-sm text-primary">Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></p>
        </div>

        <div class="glass-card p-6 rounded-xl shadow-level-1 hover:shadow-level-2 transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-success/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-success text-[24px]" style="font-variation-settings: 'FILL' 1;">receipt_long</span>
                </div>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Jumlah Transaksi</p>
            <p class="font-headline-sm text-headline-sm text-primary"><?php echo e($totalTransactions); ?></p>
        </div>

        <div class="glass-card p-6 rounded-xl shadow-level-1 hover:shadow-level-2 transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-primary-container/30 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary-container text-[24px]" style="font-variation-settings: 'FILL' 1;">analytics</span>
                </div>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Rata-rata per Transaksi</p>
            <p class="font-headline-sm text-headline-sm text-primary">Rp <?php echo e($totalTransactions > 0 ? number_format($totalRevenue / $totalTransactions, 0, ',', '.') : 0); ?></p>
        </div>
    </div>

    
    <div class="glass-card p-6 rounded-xl shadow-level-1">
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1;">trending_up</span>
                Penjualan per Bulan
            </h3>
        </div>
        <div class="space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $monthlySales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="group">
                    <div class="flex items-center gap-4 mb-2">
                        <span class="font-label-sm text-label-sm text-on-surface-variant w-16"><?php echo e(\Carbon\Carbon::createFromFormat('n', $month->month)->format('M')); ?></span>
                        <div class="flex-1 relative">
                            <div class="h-8 bg-surface-container rounded-lg overflow-hidden">
                                <div
                                    class="h-full bg-gradient-to-r from-accent to-accent/80 rounded-lg transition-all duration-500 group-hover:from-accent/90 group-hover:to-accent/70"
                                    style="width: <?php echo e($monthlySales->max('total') > 0 ? ($month->total / $monthlySales->max('total')) * 100 : 0); ?>%"
                                ></div>
                            </div>
                        </div>
                        <span class="font-label-md text-label-md text-primary w-32 text-right">Rp <?php echo e(number_format($month->total, 0, ',', '.')); ?></span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-outline text-5xl mb-4 block">bar_chart</span>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada data penjualan.</p>
                </div>
            <?php endif; ?>
        </div>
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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/seller/evaluation.blade.php ENDPATH**/ ?>