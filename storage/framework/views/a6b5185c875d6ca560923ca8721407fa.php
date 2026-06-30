<?php if (isset($component)) { $__componentOriginal37db8b2de7a964b0ad4415cba0f88ee2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal37db8b2de7a964b0ad4415cba0f88ee2 = $attributes; } ?>
<?php $component = App\View\Components\Layout\Manager::resolve(['title' => 'Dashboard Eksekutif'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.manager'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Manager::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .ambient-shadow { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .ambient-shadow-hover:hover { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); transform: translateY(-2px); transition: all 0.3s ease; }
    </style>

    
    <div class="flex justify-between items-end mb-lg">
        <div>
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Executive Dashboard</h2>
            <p class="font-body-sm text-on-surface-variant">Ringkasan kinerja bisnis secara real-time</p>
        </div>
    </div>

    
    <section class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-gutter mb-lg">
        <div class="bg-surface-container-lowest rounded-xl p-md ambient-shadow ambient-shadow-hover flex flex-col justify-between h-32 border border-outline-variant/30">
            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Omzet MTD</span>
            <div class="mt-auto">
                <span class="font-headline-sm text-headline-sm text-primary-container block">Rp <?php echo e(number_format($stats['total_revenue'], 0, ',', '.')); ?></span>
                <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 mt-1">
                    <span class="material-symbols-outlined text-sm">trending_up</span> +12%
                </span>
            </div>
        </div>
        <div class="bg-surface-container-lowest rounded-xl p-md ambient-shadow ambient-shadow-hover flex flex-col justify-between h-32 border border-outline-variant/30">
            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Laba Bersih Est.</span>
            <div class="mt-auto">
                <span class="font-headline-sm text-headline-sm text-primary block">Rp <?php echo e(number_format($stats['monthly_revenue'], 0, ',', '.')); ?></span>
                <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 mt-1">
                    <span class="material-symbols-outlined text-sm">check_circle</span> On Target
                </span>
            </div>
        </div>
        <div class="bg-surface-container-lowest rounded-xl p-md ambient-shadow ambient-shadow-hover flex flex-col justify-between h-32 border border-outline-variant/30">
            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Seller Aktif</span>
            <div class="mt-auto">
                <span class="font-headline-sm text-headline-sm text-secondary block"><?php echo e($stats['total_sellers']); ?></span>
            </div>
        </div>
        <div class="bg-surface-container-lowest rounded-xl p-md ambient-shadow ambient-shadow-hover flex flex-col justify-between h-32 border border-outline-variant/30">
            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Produk Aktif</span>
            <div class="mt-auto">
                <span class="font-headline-sm text-headline-sm text-primary block"><?php echo e($stats['total_products']); ?></span>
            </div>
        </div>
        <div class="bg-surface-container-lowest rounded-xl p-md ambient-shadow ambient-shadow-hover flex flex-col justify-between h-32 border border-outline-variant/30">
            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Revenue Bulan Ini</span>
            <div class="mt-auto">
                <span class="font-headline-sm text-headline-sm text-accent block">Rp <?php echo e(number_format($stats['monthly_revenue'], 0, ',', '.')); ?></span>
            </div>
        </div>
    </section>

    
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
        
        <div class="bg-surface-container-lowest rounded-xl p-md ambient-shadow border border-outline-variant/30 flex flex-col">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-accent">emoji_events</span>
                Top Performa Seller
            </h3>
            <div class="flex flex-col gap-4">
                <?php $__empty_1 = true; $__currentLoopData = $topSellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $seller): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center gap-4 p-3 rounded-lg hover:bg-surface-container transition-colors">
                        <?php
                            $rankColors = ['bg-accent/20 text-accent', 'bg-secondary-container/30 text-secondary', 'bg-surface-dim text-on-surface-variant'];
                            $rankColor = $rankColors[$index] ?? 'bg-surface-container text-on-surface-variant';
                        ?>
                        <div class="w-8 h-8 rounded-full <?php echo e($rankColor); ?> flex items-center justify-center font-bold font-label-md">
                            <?php echo e($index + 1); ?>

                        </div>
                        <div class="flex-1">
                            <h4 class="font-label-md text-label-md text-primary"><?php echo e($seller->name); ?></h4>
                            <p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo e($seller->total_sales_quantity ?? 0); ?> pcs terjual (Rp <?php echo e(number_format($seller->total_sales_revenue ?? 0, 0, ',', '.')); ?>)</p>
                        </div>
                        <div class="w-24 h-2 bg-surface-variant rounded-full overflow-hidden">
                            <div class="h-full bg-accent" style="width: <?php echo e(min(100, (($seller->total_sales_revenue ?? 0) / max(1, $topSellers->first()->total_sales_revenue ?? 1)) * 100)); ?>%;"></div>
                        </div>
                    </div>
                    <?php if(!$loop->last): ?>
                        <div class="w-full h-[1px] bg-outline-variant/30"></div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-md">Belum ada data seller.</p>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-surface-container-lowest rounded-xl p-md ambient-shadow border border-outline-variant/30 flex flex-col">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-accent">receipt_long</span>
                Penjualan Terbaru
            </h3>
            <div class="space-y-sm">
                <?php $__empty_1 = true; $__currentLoopData = $recentSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-accent/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px] text-accent">shopping_bag</span>
                            </div>
                            <div>
                                <p class="font-label-md text-label-md text-primary"><?php echo e($sale->seller->name); ?></p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo e($sale->details->count()); ?> macam item</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-label-md text-label-md text-accent font-bold">+Rp <?php echo e(number_format($sale->total_price, 0, ',', '.')); ?></p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo e($sale->created_at->diffForHumans()); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-md">Belum ada penjualan.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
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
<?php /**PATH C:\Users\ghali\.gemini\antigravity\scratch\sales_kopi\resources\views/pages/manager/dashboard.blade.php ENDPATH**/ ?>