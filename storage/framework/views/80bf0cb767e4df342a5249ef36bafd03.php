<?php if (isset($component)) { $__componentOriginal6bad92b5b8d182b2c036e8714f678c56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6bad92b5b8d182b2c036e8714f678c56 = $attributes; } ?>
<?php $component = App\View\Components\Layout\Seller::resolve(['title' => 'Tagihan Pembayaran'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
        <h2 class="font-headline-md text-headline-md text-primary mb-2">Tagihan Pembayaran</h2>
        <p class="font-body-sm text-on-surface-variant">Kelola tagihan dan pembayaran Anda</p>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-md mb-lg">
        <div class="glass-card p-6 rounded-xl shadow-level-1 hover:shadow-level-2 transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-warning/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-warning text-[24px]" style="font-variation-settings: 'FILL' 1;">receipt</span>
                </div>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Total Tagihan</p>
            <p class="font-headline-sm text-headline-sm text-primary">Rp <?php echo e(number_format($payments->where('status', 'unpaid')->sum('amount'), 0, ',', '.')); ?></p>
        </div>
        <div class="glass-card p-6 rounded-xl shadow-level-1 hover:shadow-level-2 transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-success/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-success text-[24px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                </div>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Sudah Dibayar</p>
            <p class="font-headline-sm text-headline-sm text-success">Rp <?php echo e(number_format($payments->where('status', 'paid')->sum('amount'), 0, ',', '.')); ?></p>
        </div>
        <div class="glass-card p-6 rounded-xl shadow-level-1 hover:shadow-level-2 transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-error/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-error text-[24px]" style="font-variation-settings: 'FILL' 1;">error</span>
                </div>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Jatuh Tempo</p>
            <p class="font-headline-sm text-headline-sm text-error">Rp <?php echo e(number_format($payments->where('status', 'overdue')->sum('amount'), 0, ',', '.')); ?></p>
        </div>
    </div>

    
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 overflow-hidden mb-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-surface-container border-b border-outline-variant font-label-sm text-label-sm text-on-surface uppercase tracking-wider">
                        <th class="py-4 px-6 font-semibold">Jumlah</th>
                        <th class="py-4 px-6 font-semibold">Jatuh Tempo</th>
                        <th class="py-4 px-6 font-semibold">Dibayar</th>
                        <th class="py-4 px-6 font-semibold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="font-body-sm text-body-sm divide-y divide-outline-variant/30">
                    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-surface-container/50 transition-colors">
                            <td class="py-4 px-6 font-label-md text-label-md text-primary">Rp <?php echo e(number_format($payment->amount, 0, ',', '.')); ?></td>
                            <td class="py-4 px-6 text-on-surface"><?php echo e($payment->due_date->format('d M Y')); ?></td>
                            <td class="py-4 px-6 text-on-surface"><?php echo e($payment->paid_at?->format('d M Y') ?? '-'); ?></td>
                            <td class="py-4 px-6 text-center">
                                <?php if($payment->status->value === 'paid'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#e6f4ea] text-[#137333] border border-[#ceead6]">
                                        <span class="material-symbols-outlined text-[14px] mr-1">check_circle</span>
                                        Sudah Dibayar
                                    </span>
                                <?php elseif($payment->status->value === 'overdue'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-error-container text-on-error-container border border-error/30">
                                        <span class="material-symbols-outlined text-[14px] mr-1">error</span>
                                        Jatuh Tempo
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FEF7E0] text-[#B06000] border border-[#FEEFC3]">
                                        <span class="material-symbols-outlined text-[14px] mr-1">schedule</span>
                                        Belum Dibayar
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">receipt_long</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada tagihan.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($payments->hasPages()): ?>
            <div class="px-6 py-4 border-t border-outline-variant/30 bg-surface-container-lowest">
                <?php echo e($payments->links()); ?>

            </div>
        <?php endif; ?>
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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/seller/payments/index.blade.php ENDPATH**/ ?>