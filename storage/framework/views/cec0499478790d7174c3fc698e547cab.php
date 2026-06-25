<?php if (isset($component)) { $__componentOriginal5ac366728813be882195f7eca26527ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ac366728813be882195f7eca26527ba = $attributes; } ?>
<?php $component = App\View\Components\Layout\Admin::resolve(['title' => 'Pendaftaran Seller'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Admin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .shadow-ambient { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .shadow-ambient-hover { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
    </style>

    
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-lg gap-4">
        <div>
            <h2 class="font-headline-md text-headline-md text-primary-container mb-2">Pendaftaran Seller Baru</h2>
            <p class="font-body-md text-on-surface-variant"><?php echo e($sellers->total()); ?> Menunggu Review</p>
        </div>
        <div class="flex border-b border-outline-variant/30">
            <button class="px-4 py-2 font-label-md text-label-md text-accent border-b-2 border-accent">Menunggu Review (<?php echo e($sellers->total()); ?>)</button>
            <a href="<?php echo e(route('admin.sellers.pending')); ?>" class="px-4 py-2 font-label-md text-label-md text-on-surface-variant hover:text-primary-container transition-colors">Semua Seller</a>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-md">
        <?php $__empty_1 = true; $__currentLoopData = $sellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seller): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-surface-container-lowest rounded-xl p-md shadow-ambient hover:shadow-ambient-hover transition-shadow duration-300 border border-surface-variant flex flex-col">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-primary-container text-[20px]"><?php echo e($seller->sellerProfile->store_name ?? $seller->name); ?></h3>
                        <p class="font-body-sm text-on-surface-variant"><?php echo e($seller->name); ?></p>
                    </div>
                    <span class="bg-surface-container px-3 py-1 rounded-full font-label-sm text-label-sm text-secondary">Baru</span>
                </div>
                <div class="space-y-2 mb-4 flex-1">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[18px]">location_on</span>
                        <span class="font-body-sm text-body-sm"><?php echo e($seller->sellerProfile->city ?? '-'); ?></span>
                    </div>
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[18px]">mail</span>
                        <span class="font-body-sm text-body-sm"><?php echo e($seller->email); ?></span>
                    </div>
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                        <span class="font-body-sm text-body-sm"><?php echo e($seller->created_at->format('d M Y')); ?></span>
                    </div>
                </div>
                <div class="flex gap-3 mt-4 pt-4 border-t border-surface-variant">
                    <form action="<?php echo e(route('admin.sellers.approve', $seller)); ?>" method="POST" class="flex-1">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full py-2.5 bg-success/10 border border-success text-success rounded-lg font-label-sm hover:bg-success hover:text-white transition-colors flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            Setujui
                        </button>
                    </form>
                    <form action="<?php echo e(route('admin.sellers.reject', $seller)); ?>" method="POST" class="flex-1">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full py-2.5 bg-error/10 border border-error text-error rounded-lg font-label-sm hover:bg-error hover:text-white transition-colors flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">cancel</span>
                            Tolak
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-3 text-center py-12">
                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">storefront</span>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada pendaftaran seller baru.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-lg">
        <?php echo e($sellers->links()); ?>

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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/admin/sellers/pending.blade.php ENDPATH**/ ?>