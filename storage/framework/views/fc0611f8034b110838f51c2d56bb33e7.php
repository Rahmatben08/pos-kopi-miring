<?php if (isset($component)) { $__componentOriginal6bad92b5b8d182b2c036e8714f678c56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6bad92b5b8d182b2c036e8714f678c56 = $attributes; } ?>
<?php $component = App\View\Components\Layout\Seller::resolve(['title' => 'Dashboard'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.seller'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Seller::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <main class="flex-1 md:ml-64 pt-20 md:pt-10 px-margin-mobile md:px-margin-desktop pb-20 min-h-screen">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-lg gap-6">
            <div>
                <h1 class="font-headline-md text-[28px] text-primary mb-1">Halo, <?php echo e(auth()->user()->store->name ?? 'Toko'); ?> 👋</h1>
                <p class="font-body-sm text-on-surface-variant"><?php echo e(now()->translatedFormat('l, d F Y')); ?></p>
            </div>
            <div class="flex gap-4 w-full md:w-auto">
                <a href="<?php echo e(route('seller.payments.index')); ?>" class="flex-1 md:flex-none border-2 border-primary text-primary font-label-md px-6 py-3 rounded-lg hover:bg-primary/5 transition-colors text-center">
                    Setor Pembayaran
                </a>
                <a href="<?php echo e(route('seller.sales.create')); ?>" class="flex-1 md:flex-none bg-accent text-on-primary font-label-md px-6 py-3 rounded-lg shadow-sm hover:bg-accent/90 transition-colors text-center">
                    Input Penjualan
                </a>
            </div>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-md mb-xl">
            
            <div class="glass-card p-md flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="font-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Stok Etalase Aktif</p>
                        <h3 class="font-headline-md text-[36px] text-primary leading-none"><?php echo e($stats['active_stock'] ?? 0); ?> <span class="text-body-lg">pcs</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-warning/10 flex items-center justify-center text-warning">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">shopping_bag</span>
                    </div>
                </div>
                <p class="font-body-sm text-on-surface-variant flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px] text-error">arrow_downward</span>
                    <?php echo e($stats['sold_today'] ?? 0); ?> terjual hari ini
                </p>
            </div>

            
            <div class="glass-card p-md flex flex-col justify-between border-t-4 border-t-error">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="font-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Belum Disetor</p>
                        <h3 class="font-headline-md text-[24px] md:text-[28px] text-accent leading-none mb-2">Rp <?php echo e(number_format($stats['unsettled_amount'] ?? 0, 0, ',', '.')); ?></h3>
                        <?php if(($stats['unsettled_amount'] ?? 0) > 0): ?>
                            <span class="inline-block bg-error text-on-error font-label-sm px-2 py-1 rounded-sm text-[10px]">BELUM LUNAS</span>
                        <?php endif; ?>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-error/10 flex items-center justify-center text-error">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">account_balance_wallet</span>
                    </div>
                </div>
                <div class="h-4"></div>
            </div>

            
            <div class="glass-card p-md flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="font-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Penjualan Bulan <?php echo e(now()->translatedFormat('F')); ?></p>
                        <h3 class="font-headline-md text-[36px] text-primary leading-none"><?php echo e($stats['monthly_sales'] ?? 0); ?> <span class="text-body-lg">pcs</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-success/10 flex items-center justify-center text-success">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">monitoring</span>
                    </div>
                </div>
                <p class="font-body-sm text-success flex items-center gap-1 font-medium">
                    <span class="material-symbols-outlined text-[16px]">arrow_upward</span>
                    <?php echo e($stats['monthly_growth'] ?? 0); ?>% dari bulan lalu
                </p>
            </div>

            
            <div class="glass-card p-md flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="font-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Barang Retur</p>
                        <h3 class="font-headline-md text-[36px] text-primary leading-none"><?php echo e($stats['pending_returns'] ?? 0); ?> <span class="text-body-lg">pcs</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-warning/10 flex items-center justify-center text-warning">
                        <span class="material-symbols-outlined">refresh</span>
                    </div>
                </div>
                <p class="font-body-sm text-warning flex items-center gap-1 font-medium">
                    <span class="material-symbols-outlined text-[16px]">sync</span>
                    <?php echo e($stats['processing_returns'] ?? 0); ?> sedang diproses
                </p>
            </div>
        </div>

        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-md">
            
            <div class="lg:col-span-2 space-y-md">
                
                <div class="glass-card p-md">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-headline-sm text-primary">Stok Snapshot</h2>
                        <a href="<?php echo e(route('seller.stock.index')); ?>" class="text-secondary font-label-md hover:text-primary transition-colors flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px]">filter_list</span> Filter
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left font-body-sm">
                            <thead>
                                <tr class="text-on-surface-variant border-b border-outline-variant/30">
                                    <th class="pb-3 font-medium">Nama Produk</th>
                                    <th class="pb-3 font-medium text-right">Stok Masuk</th>
                                    <th class="pb-3 font-medium text-right">Terjual</th>
                                    <th class="pb-3 font-medium text-right">Sisa</th>
                                    <th class="pb-3 font-medium text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/20">
                                <?php $__empty_1 = true; $__currentLoopData = $stockItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="hover:bg-surface-variant/30 transition-colors">
                                        <td class="py-4 font-medium text-primary"><?php echo e($item->variant->product->name ?? 'Produk'); ?></td>
                                        <td class="py-4 text-right"><?php echo e($item->stock_in); ?></td>
                                        <td class="py-4 text-right"><?php echo e($item->sold); ?></td>
                                        <td class="py-4 text-right font-semibold <?php echo e($item->remaining <= 0 ? 'text-error' : ($item->remaining <= 5 ? 'text-warning' : '')); ?>"><?php echo e($item->remaining); ?></td>
                                        <td class="py-4 text-center">
                                            <?php if($item->remaining <= 0): ?>
                                                <span class="inline-block bg-error/10 text-error font-label-sm px-3 py-1 rounded-full">Habis</span>
                                            <?php elseif($item->remaining <= 5): ?>
                                                <span class="inline-block bg-warning/10 text-warning font-label-sm px-3 py-1 rounded-full">Menipis</span>
                                            <?php else: ?>
                                                <span class="inline-block bg-success/10 text-success font-label-sm px-3 py-1 rounded-full">Aman</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-on-surface-variant">Belum ada data stok.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 pt-4 border-t border-outline-variant/30 text-center">
                        <a class="text-secondary font-label-md hover:text-primary transition-colors inline-flex items-center gap-1" href="<?php echo e(route('seller.stock.index')); ?>">
                            Lihat Semua Stok <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </div>

                
                <div class="glass-card p-md">
                    <h2 class="font-headline-sm text-primary mb-6">Penjualan Terakhir</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left font-body-sm">
                            <thead>
                                <tr class="text-on-surface-variant border-b border-outline-variant/30">
                                    <th class="pb-3 font-medium">Tanggal</th>
                                    <th class="pb-3 font-medium">Produk</th>
                                    <th class="pb-3 font-medium text-right">Qty</th>
                                    <th class="pb-3 font-medium text-right">Total</th>
                                    <th class="pb-3 font-medium text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/20">
                                <?php $__empty_1 = true; $__currentLoopData = $recentSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="hover:bg-surface-variant/30 transition-colors">
                                        <td class="py-4 text-on-surface-variant"><?php echo e($sale->created_at->format('d M, H:i')); ?></td>
                                        <td class="py-4 font-medium text-primary"><?php echo e($sale->variant->product->name ?? 'Produk'); ?></td>
                                        <td class="py-4 text-right"><?php echo e($sale->quantity); ?></td>
                                        <td class="py-4 text-right">Rp <?php echo e(number_format($sale->total_price, 0, ',', '.')); ?></td>
                                        <td class="py-4 text-center">
                                            <?php if($sale->is_settled): ?>
                                                <span class="inline-block bg-success/10 text-success font-label-sm px-3 py-1 rounded-full">Sudah Disetor</span>
                                            <?php else: ?>
                                                <span class="inline-block bg-surface-container text-on-surface font-label-sm px-3 py-1 rounded-full border border-outline-variant/50">Dicatat</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-on-surface-variant">
                                            Belum ada penjualan. <a href="<?php echo e(route('seller.sales.create')); ?>" class="text-brand-accent hover:underline">Catat penjualan pertama</a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 pt-4 border-t border-outline-variant/30 text-center">
                        <a class="text-secondary font-label-md hover:text-primary transition-colors inline-flex items-center gap-1" href="<?php echo e(route('seller.sales.history')); ?>">
                            Lihat Semua <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="lg:col-span-1">
                
                <div class="glass-card p-md h-full">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-headline-sm text-primary">Notifikasi Aktif</h2>
                        <span class="w-2 h-2 rounded-full bg-error animate-pulse"></span>
                    </div>
                    <ul class="space-y-4">
                        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <li class="bg-surface-container-low p-4 rounded-lg border-l-4 <?php echo e($notif->type === 'urgent' ? 'border-error' : ($notif->type === 'warning' ? 'border-warning' : 'border-accent')); ?> flex gap-3 shadow-sm">
                                <span class="material-symbols-outlined <?php echo e($notif->type === 'urgent' ? 'text-error' : ($notif->type === 'warning' ? 'text-warning' : 'text-accent')); ?> mt-0.5" style="font-variation-settings: 'FILL' 1;">
                                    <?php if($notif->type === 'urgent'): ?>
                                        error
                                    <?php elseif($notif->type === 'warning'): ?>
                                        warning
                                    <?php else: ?>
                                        info
                                    <?php endif; ?>
                                </span>
                                <div>
                                    <p class="font-body-sm text-[13px] font-bold text-primary mb-1"><?php echo e($notif->message); ?></p>
                                    <p class="font-label-sm text-on-surface-variant text-[11px]"><?php echo e($notif->created_at->diffForHumans()); ?></p>
                                </div>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <li class="text-center py-8 text-on-surface-variant">
                                <span class="material-symbols-outlined text-[48px] text-outline mb-sm block">notifications_off</span>
                                <p class="font-body-sm">Tidak ada notifikasi aktif.</p>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </main>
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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/seller/dashboard.blade.php ENDPATH**/ ?>