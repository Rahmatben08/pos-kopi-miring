<?php if (isset($component)) { $__componentOriginal6bad92b5b8d182b2c036e8714f678c56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6bad92b5b8d182b2c036e8714f678c56 = $attributes; } ?>
<?php $component = App\View\Components\Layout\Seller::resolve(['title' => 'Riwayat Penjualan'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

    
    <section class="bg-surface-container-lowest p-4 rounded-xl shadow-level-1 border border-outline-variant/30 mb-lg">
        <form action="<?php echo e(route('seller.sales.history')); ?>" method="GET">
            <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                <div class="flex flex-wrap items-center gap-4 w-full md:w-auto">
                    <div class="flex items-center border border-outline-variant rounded-md overflow-hidden bg-surface-container-lowest focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                        <div class="pl-3 py-2 text-on-surface-variant bg-surface-container">
                            <span class="material-symbols-outlined text-[18px]">calendar_month</span>
                        </div>
                        <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>" class="border-0 focus:ring-0 text-body-sm font-body-sm py-2 px-3 text-on-surface bg-transparent">
                        <span class="text-on-surface-variant px-2">-</span>
                        <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>" class="border-0 focus:ring-0 text-body-sm font-body-sm py-2 px-3 text-on-surface bg-transparent">
                    </div>
                </div>
                <button type="submit" class="w-full md:w-auto flex items-center justify-center gap-2 bg-primary text-white px-4 py-2 rounded-md font-label-sm text-label-sm hover:bg-primary-container transition-colors whitespace-nowrap shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">filter_list</span>
                    Filter
                </button>
            </div>
        </form>
    </section>

    
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-lg">
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-level-1 border border-outline-variant/30 flex flex-col gap-2 hover:shadow-level-2 transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-surface-container rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider relative z-10">Total Transaksi</p>
            <h3 class="font-headline-md text-headline-md text-primary relative z-10 mt-2"><?php echo e($sales->total()); ?></h3>
        </div>
        <div class="bg-primary p-6 rounded-xl shadow-level-1 flex flex-col gap-2 hover:shadow-level-2 transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary-container rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
            <p class="font-label-sm text-label-sm text-secondary-container uppercase tracking-wider relative z-10">Total Penjualan</p>
            <h3 class="font-headline-md text-headline-md text-accent relative z-10 mt-2">Rp <?php echo e(number_format($sales->sum('total_price'), 0, ',', '.')); ?></h3>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-level-1 border border-outline-variant/30 flex flex-col gap-2 hover:shadow-level-2 transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-surface-container rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider relative z-10">Rata-rata per Transaksi</p>
            <h3 class="font-headline-md text-headline-md text-primary relative z-10 mt-2">Rp <?php echo e($sales->count() > 0 ? number_format($sales->sum('total_price') / $sales->count(), 0, ',', '.') : 0); ?></h3>
        </div>
    </section>

    
    <section class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 overflow-hidden mb-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-surface-container border-b border-outline-variant font-label-sm text-label-sm text-on-surface uppercase tracking-wider">
                        <th class="py-4 px-6 font-semibold">Tanggal</th>
                        <th class="py-4 px-6 font-semibold">Produk</th>
                        <th class="py-4 px-6 font-semibold text-right">Qty</th>
                        <th class="py-4 px-6 font-semibold text-right">Total</th>
                        <th class="py-4 px-6 font-semibold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="font-body-sm text-body-sm divide-y divide-outline-variant/30">
                    <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-surface-container/50 transition-colors">
                            <td class="py-4 px-6 text-on-surface">
                                <?php echo e($sale->sale_date->format('d M Y')); ?>

                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-surface-variant rounded flex items-center justify-center text-secondary">
                                        <span class="material-symbols-outlined text-[20px]">coffee</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-primary"><?php echo e($sale->variant->product->name ?? '-'); ?></span>
                                        <p class="text-xs text-on-surface-variant"><?php echo e($sale->variant->weight_grams); ?>g</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-right"><?php echo e($sale->quantity); ?></td>
                            <td class="py-4 px-6 text-right font-medium text-primary">Rp <?php echo e(number_format($sale->total_price, 0, ',', '.')); ?></td>
                            <td class="py-4 px-6 text-center">
                                <?php if($sale->status->value === 'paid'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#e6f4ea] text-[#137333] border border-[#ceead6]">
                                        <span class="material-symbols-outlined text-[14px] mr-1">check_circle</span>
                                        Sudah Disetor
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-surface-container border border-outline text-on-surface-variant">
                                        Belum Disetor
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">receipt_long</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat penjualan.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($sales->hasPages()): ?>
            <div class="px-6 py-4 flex items-center justify-between border-t border-outline-variant/30 bg-surface-container-lowest">
                <div class="font-body-sm text-body-sm text-on-surface-variant">
                    Menampilkan <?php echo e($sales->firstItem()); ?>-<?php echo e($sales->lastItem()); ?> dari <?php echo e($sales->total()); ?> transaksi
                </div>
                <div class="flex items-center gap-1">
                    <?php echo e($sales->links()); ?>

                </div>
            </div>
        <?php endif; ?>
    </section>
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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/seller/sales/history.blade.php ENDPATH**/ ?>