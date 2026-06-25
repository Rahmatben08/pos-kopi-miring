<?php if (isset($component)) { $__componentOriginal6bad92b5b8d182b2c036e8714f678c56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6bad92b5b8d182b2c036e8714f678c56 = $attributes; } ?>
<?php $component = App\View\Components\Layout\Seller::resolve(['title' => 'Status Retur'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

    
    <div class="flex justify-between items-center mb-lg">
        <div>
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Status Retur Barang</h2>
            <p class="font-body-sm text-on-surface-variant">Pantau status pengajuan retur Anda</p>
        </div>
        <a href="<?php echo e(route('seller.returns.create')); ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Ajukan Retur Baru
        </a>
    </div>

    
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 overflow-hidden mb-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-surface-container border-b border-outline-variant font-label-sm text-label-sm text-on-surface uppercase tracking-wider">
                        <th class="py-4 px-6 font-semibold">Tanggal</th>
                        <th class="py-4 px-6 font-semibold">Produk</th>
                        <th class="py-4 px-6 font-semibold text-center">Qty</th>
                        <th class="py-4 px-6 font-semibold">Alasan</th>
                        <th class="py-4 px-6 font-semibold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="font-body-sm text-body-sm divide-y divide-outline-variant/30">
                    <?php $__empty_1 = true; $__currentLoopData = $returns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-surface-container/50 transition-colors">
                            <td class="py-4 px-6 text-on-surface"><?php echo e($return->created_at->format('d M Y')); ?></td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-surface-variant rounded-lg flex items-center justify-center">
                                        <span class="material-symbols-outlined text-secondary text-[20px]">inventory_2</span>
                                    </div>
                                    <div>
                                        <p class="font-label-md text-label-md text-primary"><?php echo e($return->variant->product->name ?? '-'); ?></p>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo e($return->variant->weight_grams ?? 0); ?>g</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center font-medium"><?php echo e($return->quantity); ?></td>
                            <td class="py-4 px-6 text-on-surface-variant"><?php echo e(Str::limit($return->reason, 40)); ?></td>
                            <td class="py-4 px-6 text-center">
                                <?php if($return->status->value === 'pending'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FEF7E0] text-[#B06000] border border-[#FEEFC3]">
                                        <span class="material-symbols-outlined text-[14px] mr-1">schedule</span>
                                        Menunggu
                                    </span>
                                <?php elseif($return->status->value === 'approved'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#e6f4ea] text-[#137333] border border-[#ceead6]">
                                        <span class="material-symbols-outlined text-[14px] mr-1">check_circle</span>
                                        Disetujui
                                    </span>
                                <?php elseif($return->status->value === 'rejected'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-error-container text-on-error-container border border-error/30">
                                        <span class="material-symbols-outlined text-[14px] mr-1">cancel</span>
                                        Ditolak
                                    </span>
                                <?php elseif($return->status->value === 'shipped'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-surface-container text-on-surface-variant border border-outline">
                                        <span class="material-symbols-outlined text-[14px] mr-1">local_shipping</span>
                                        Dikirim
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">assignment_return</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada pengajuan retur.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($returns->hasPages()): ?>
            <div class="px-6 py-4 border-t border-outline-variant/30 bg-surface-container-lowest">
                <?php echo e($returns->links()); ?>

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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/seller/returns/status.blade.php ENDPATH**/ ?>