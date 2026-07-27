<?php if (isset($component)) { $__componentOriginal5ac366728813be882195f7eca26527ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ac366728813be882195f7eca26527ba = $attributes; } ?>
<?php $component = App\View\Components\Layout\Admin::resolve(['title' => 'Dashboard'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Admin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <main class="flex-1 p-margin-mobile md:p-margin-desktop bg-background max-w-container-max mx-auto w-full">
        
        <div class="mb-lg">
            <h2 class="font-headline-md text-headline-md text-primary mb-xs">Operasional Dashboard</h2>
            <p class="font-body-md text-body-md text-on-surface-variant"><?php echo e(now()->translatedFormat('l, d F Y')); ?></p>
        </div>

        
        <section aria-label="Urgent Notifications" class="mb-lg">
            <div class="flex gap-md overflow-x-auto pb-sm snap-x">
                
                <div class="min-w-[300px] shrink-0 bg-surface rounded-xl p-md shadow-level-1 border border-error-container flex flex-col justify-between snap-start transition-shadow duration-300 hover:shadow-level-2">
                    <div class="flex items-start gap-sm mb-md">
                        <span class="material-symbols-outlined text-error" style="font-variation-settings: 'FILL' 1;">error</span>
                        <div>
                            <h3 class="font-label-md text-label-md text-on-surface"><?php echo e($stats['pending_payments'] ?? 5); ?> bukti transfer menunggu verifikasi</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">10m ago</p>
                        </div>
                    </div>
                    <a href="<?php echo e(route('admin.sales.index')); ?>" class="bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md py-2 px-md rounded-lg transition-colors self-start text-center inline-block">Tangani</a>
                </div>

                
                <div class="min-w-[300px] shrink-0 bg-surface rounded-xl p-md shadow-level-1 border border-brand-gold/20 flex flex-col justify-between snap-start transition-shadow duration-300 hover:shadow-level-2">
                    <div class="flex items-start gap-sm mb-md">
                        <span class="material-symbols-outlined text-brand-gold" style="font-variation-settings: 'FILL' 1;">warning</span>
                        <div>
                            <h3 class="font-label-md text-label-md text-on-surface"><?php echo e($stats['pending_returns'] ?? 2); ?> retur barang belum diverifikasi</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">45m ago</p>
                        </div>
                    </div>
                    <a href="<?php echo e(route('admin.returns.index')); ?>" class="bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md py-2 px-md rounded-lg transition-colors self-start text-center inline-block">Tangani</a>
                </div>

                
                <div class="min-w-[300px] shrink-0 bg-surface rounded-xl p-md shadow-level-1 border border-secondary-container flex flex-col justify-between snap-start transition-shadow duration-300 hover:shadow-level-2">
                    <div class="flex items-start gap-sm mb-md">
                        <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        <div>
                            <h3 class="font-label-md text-label-md text-on-surface">Produksi batch #045 siap diverifikasi</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">2h ago</p>
                        </div>
                    </div>
                    <a href="<?php echo e(route('admin.production.batch')); ?>" class="bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md py-2 px-md rounded-lg transition-colors self-start text-center inline-block">Tangani</a>
                </div>
            </div>
        </section>

        
        <section aria-label="Key Statistics" class="mb-xl">
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-md">
                
                <div class="bg-surface rounded-xl p-md shadow-level-1 flex flex-col justify-center">
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-sm uppercase tracking-wider">Transfer Menunggu Verif</p>
                    <p class="font-headline-md text-headline-md text-brand-gold font-bold"><?php echo e($stats['pending_payments'] ?? 5); ?></p>
                </div>

                
                <div class="bg-surface rounded-xl p-md shadow-level-1 flex flex-col justify-center">
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-sm uppercase tracking-wider">Total Produk</p>
                    <p class="font-headline-md text-headline-md text-primary font-bold"><?php echo e($stats['total_products']); ?></p>
                </div>

                
                <div class="bg-surface rounded-xl p-md shadow-level-1 flex flex-col justify-center">
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-sm uppercase tracking-wider">Total Penjualan</p>
                    <p class="font-headline-md text-headline-md text-primary font-bold"><?php echo e($stats['total_sales']); ?></p>
                </div>

                
                <div class="bg-surface rounded-xl p-md shadow-level-1 flex flex-col justify-center">
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-sm uppercase tracking-wider">Seller Aktif</p>
                    <p class="font-headline-md text-headline-md text-primary font-bold"><?php echo e($stats['total_sellers']); ?></p>
                </div>

                
                <div class="bg-surface rounded-xl p-md shadow-level-1 flex flex-col justify-center">
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-sm uppercase tracking-wider">Retur Pending</p>
                    <p class="font-headline-md text-headline-md text-warning font-bold"><?php echo e($stats['pending_returns']); ?></p>
                </div>
            </div>
        </section>

        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-md">
            <div class="lg:col-span-2">
                <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <div class="flex items-center justify-between mb-md">
                        <h2 class="font-headline-sm text-headline-sm text-primary">Penjualan Terbaru</h2>
                        <a href="<?php echo e(route('admin.sales.index')); ?>" class="font-label-sm text-label-sm text-brand-gold hover:underline">Lihat Semua</a>
                    </div>
                    <div class="space-y-sm">
                        <?php $__empty_1 = true; $__currentLoopData = $recentSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors">
                                <div class="flex items-center gap-sm">
                                    <div class="w-10 h-10 rounded-lg bg-brand-gold/10 flex items-center justify-center">
                                        <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'shopping_bag','class' => 'text-[20px] text-brand-gold'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Icons\Icon::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $attributes = $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__attributesOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8)): ?>
<?php $component = $__componentOriginal025ff14ab74f8234b5455f3570ad38e8; ?>
<?php unset($__componentOriginal025ff14ab74f8234b5455f3570ad38e8); ?>
<?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="font-label-md text-label-md"><?php echo e($sale->details->count()); ?> Item (<?php echo e($sale->details->sum('quantity')); ?> qty)</p>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo e($sale->seller->name); ?></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-label-md text-label-md text-brand-gold">+Rp <?php echo e(number_format($sale->total_price, 0, ',', '.')); ?></p>
                                    <?php if (isset($component)) { $__componentOriginal1ed410a8a98c5bef16bedf3004907725 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1ed410a8a98c5bef16bedf3004907725 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Badge::resolve(['variant' => $sale->status->value === 'paid' ? 'success' : 'warning','size' => 'sm'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Badge::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?><?php echo e($sale->status->value); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1ed410a8a98c5bef16bedf3004907725)): ?>
<?php $attributes = $__attributesOriginal1ed410a8a98c5bef16bedf3004907725; ?>
<?php unset($__attributesOriginal1ed410a8a98c5bef16bedf3004907725); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1ed410a8a98c5bef16bedf3004907725)): ?>
<?php $component = $__componentOriginal1ed410a8a98c5bef16bedf3004907725; ?>
<?php unset($__componentOriginal1ed410a8a98c5bef16bedf3004907725); ?>
<?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-md">Belum ada penjualan.</p>
                        <?php endif; ?>
                    </div>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
            </div>

            <div>
                <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <div class="flex items-center justify-between mb-md">
                        <h2 class="font-headline-sm text-headline-sm text-primary">Notifikasi</h2>
                        <a href="<?php echo e(route('admin.notifications.index')); ?>" class="font-label-sm text-label-sm text-brand-gold hover:underline">Semua</a>
                    </div>
                    <div class="space-y-sm">
                        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="p-3 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors">
                                <p class="font-label-sm text-label-sm"><?php echo e($notification->title); ?></p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1"><?php echo e(Str::limit($notification->message, 60)); ?></p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-md">Tidak ada notifikasi baru.</p>
                        <?php endif; ?>
                    </div>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
            </div>
        </div>
    </main>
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
<?php /**PATH /Users/user/Projects/pos-kopi-miring/resources/views/pages/admin/dashboard.blade.php ENDPATH**/ ?>