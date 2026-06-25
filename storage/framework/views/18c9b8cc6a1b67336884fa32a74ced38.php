<?php if (isset($component)) { $__componentOriginal5ac366728813be882195f7eca26527ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ac366728813be882195f7eca26527ba = $attributes; } ?>
<?php $component = App\View\Components\Layout\Admin::resolve(['title' => 'Retur Barang'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Admin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .shadow-soft {
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
        .shadow-hover:hover {
            box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12);
        }
    </style>

    
    <div class="flex justify-between items-end mb-lg">
        <div>
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Verifikasi Barang Retur</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo e($returns->total()); ?> Permintaan menunggu verifikasi</p>
        </div>
        <div class="flex gap-2">
            <button class="px-4 py-2 bg-surface border border-outline-variant rounded-full font-label-sm text-on-surface flex items-center gap-2 hover:bg-surface-variant transition-colors">
                <span class="material-symbols-outlined text-[16px]">filter_list</span>
                Filter
            </button>
        </div>
    </div>

    
    <div class="flex gap-2 mb-lg border-b border-outline-variant/30">
        <a href="<?php echo e(route('admin.returns.index') . '?status='); ?>" class="px-4 py-2 font-label-sm <?php echo e(!request('status') ? 'text-primary-container border-b-2 border-primary-container' : 'text-on-surface-variant hover:text-primary'); ?> transition-colors">Semua</a>
        <a href="<?php echo e(route('admin.returns.index') . '?status=pending'); ?>" class="px-4 py-2 font-label-sm <?php echo e(request('status') === 'pending' ? 'text-primary-container border-b-2 border-primary-container' : 'text-on-surface-variant hover:text-primary'); ?> transition-colors">Pending</a>
        <a href="<?php echo e(route('admin.returns.index') . '?status=approved'); ?>" class="px-4 py-2 font-label-sm <?php echo e(request('status') === 'approved' ? 'text-primary-container border-b-2 border-primary-container' : 'text-on-surface-variant hover:text-primary'); ?> transition-colors">Disetujui</a>
        <a href="<?php echo e(route('admin.returns.index') . '?status=rejected'); ?>" class="px-4 py-2 font-label-sm <?php echo e(request('status') === 'rejected' ? 'text-primary-container border-b-2 border-primary-container' : 'text-on-surface-variant hover:text-primary'); ?> transition-colors">Ditolak</a>
    </div>

    
    <div class="flex flex-col gap-4">
        <?php $__empty_1 = true; $__currentLoopData = $returns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-surface rounded-xl shadow-soft p-5 border <?php echo e($return->status->value === 'pending' ? 'border-secondary-container border-2' : 'border-outline-variant'); ?> cursor-pointer transition-all duration-200 relative overflow-hidden hover:shadow-hover">
                <?php if($return->status->value === 'pending'): ?>
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-secondary"></div>
                <?php endif; ?>
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-surface-container border border-outline-variant flex items-center justify-center overflow-hidden">
                            <span class="material-symbols-outlined text-outline">storefront</span>
                        </div>
                        <div>
                            <h4 class="font-label-md text-label-md text-primary"><?php echo e($return->seller->name); ?></h4>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">#RET-<?php echo e(str_pad($return->id, 4, '0', STR_PAD_LEFT)); ?></span>
                        </div>
                    </div>
                    <div class="flex flex-col items-end">
                        <?php
                            $statusColors = [
                                'pending' => 'bg-[#FFF3CD] text-[#856404] border-[#FFEEBA]',
                                'approved' => 'bg-[#e6f4ea] text-[#137333] border-[#ceead6]',
                                'rejected' => 'bg-error-container text-error border-error/20',
                                'shipped' => 'bg-surface-container text-on-surface-variant border-outline-variant',
                            ];
                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                'shipped' => 'Dikirim',
                            ];
                        ?>
                        <span class="<?php echo e($statusColors[$return->status->value] ?? 'bg-surface-container text-on-surface-variant border-outline-variant'); ?> px-3 py-1 rounded-full font-label-sm text-label-sm border"><?php echo e($statusLabels[$return->status->value] ?? ucfirst($return->status->value)); ?></span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant mt-1"><?php echo e($return->created_at->diffForHumans()); ?></span>
                    </div>
                </div>
                <div class="mb-4">
                    <p class="font-body-md text-body-md text-on-surface font-medium mb-1"><?php echo e($return->variant->product->name ?? '-'); ?> <?php echo e($return->variant->weight_grams ?? ''); ?>g | <?php echo e($return->quantity); ?> pcs</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2"><span class="font-medium">Alasan:</span> <?php echo e(Str::limit($return->reason, 100)); ?></p>
                </div>
                <?php if($return->status->value === 'pending'): ?>
                    <div class="flex justify-end">
                        <a href="<?php echo e(route('admin.returns.show', $return)); ?>" class="px-4 py-2 bg-accent hover:bg-accent/90 text-white rounded-lg font-label-sm transition-colors flex items-center gap-2">
                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                            Verifikasi
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="bg-surface rounded-xl shadow-soft p-12 text-center">
                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">inbox</span>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada retur ditemukan.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-lg">
        <?php echo e($returns->links()); ?>

    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5ac366728813be882195f7eca26527ba)): ?>
<?php $attributes = $__attributesOriginal5ac366728813be882195f7eca26527ba; ?>
<?php unset($__attributesOriginal5ac366728813be882195f7eca26527ba); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5ac366728813be882195f7eca26527ba)): ?>
<?php $component = $__componentOriginal5ac366728813be882195f7eca26527ba; ?>
<?php unset($__componentOriginal5ac366728813be882195f7eca26527ba); ?>
<?php endif; ?>
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/admin/returns/index.blade.php ENDPATH**/ ?>