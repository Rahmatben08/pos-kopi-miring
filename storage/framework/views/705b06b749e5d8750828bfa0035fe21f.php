<?php if (isset($component)) { $__componentOriginal5ac366728813be882195f7eca26527ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ac366728813be882195f7eca26527ba = $attributes; } ?>
<?php $component = App\View\Components\Layout\Admin::resolve(['title' => 'Stok Gudang'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Admin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .shadow-ambient-1 { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .shadow-ambient-2 { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
    </style>

    <?php
        $totalStock = $products->sum(fn($p) => $p->variants->sum('stock_quantity'));
        $totalProducts = $products->count();
        $criticalStock = $products->filter(fn($p) => $p->variants->sum('stock_quantity') < 50)->count();
    ?>

    
    <div class="flex justify-between items-end mb-lg">
        <div>
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Stok Gudang Utama</h2>
            <p class="font-body-sm text-on-surface-variant">Manage inventory and distribution</p>
        </div>
        <div class="flex items-center gap-4">
            <form action="<?php echo e(route('admin.stock.index')); ?>" method="GET" class="flex items-center gap-3">
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="pl-10 pr-4 py-2 border border-outline-variant rounded-full bg-surface-container-low text-on-surface font-body-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary w-64" placeholder="Cari produk..." />
                </div>
                <label class="flex items-center gap-2 cursor-pointer px-4 py-2 border border-outline-variant rounded-lg bg-surface-container-low">
                    <input type="checkbox" name="low_stock" value="1" <?php if(request('low_stock')): echo 'checked'; endif; ?> class="rounded border-outline-variant text-accent focus:ring-accent">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Stok Menipis</span>
                </label>
            </form>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-lg">
        <div class="bg-surface-container-lowest p-6 rounded-xl border border-surface-variant shadow-ambient-1 hover:shadow-ambient-2 transition-shadow">
            <div class="flex items-center gap-3 mb-2 text-on-surface-variant">
                <span class="material-symbols-outlined">inventory</span>
                <h3 class="font-label-md">Total Stok</h3>
            </div>
            <p class="font-headline-md text-primary mt-4"><?php echo e(number_format($totalStock)); ?> <span class="font-body-md text-on-surface-variant">pcs</span></p>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl border border-surface-variant shadow-ambient-1 hover:shadow-ambient-2 transition-shadow">
            <div class="flex items-center gap-3 mb-2 text-on-surface-variant">
                <span class="material-symbols-outlined">check_circle</span>
                <h3 class="font-label-md">Produk Aktif</h3>
            </div>
            <p class="font-headline-md text-primary mt-4"><?php echo e($totalProducts); ?> <span class="font-body-md text-on-surface-variant">jenis</span></p>
        </div>
        <div class="bg-error-container p-6 rounded-xl border border-error/20 shadow-ambient-1">
            <div class="flex items-center gap-3 mb-2 text-on-error-container">
                <span class="material-symbols-outlined">warning</span>
                <h3 class="font-label-md">Stok Kritis (&lt; 50 pcs)</h3>
            </div>
            <p class="font-headline-md text-error mt-4"><?php echo e($criticalStock); ?> <span class="font-body-md text-on-error-container opacity-80">produk</span></p>
        </div>
    </div>

    
    <div class="mb-lg">
        <div class="flex justify-between items-end mb-6">
            <h3 class="font-headline-sm text-primary">Inventory Listing</h3>
        </div>
        <div class="bg-surface-container-lowest border border-surface-variant rounded-xl overflow-hidden shadow-ambient-1">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-surface-variant bg-surface-container-low/50">
                            <th class="py-4 px-6 font-label-sm text-on-surface-variant uppercase tracking-wider">Produk & Varian</th>
                            <th class="py-4 px-6 font-label-sm text-on-surface-variant uppercase tracking-wider w-64">Stok Tersedia</th>
                            <th class="py-4 px-6 font-label-sm text-on-surface-variant uppercase tracking-wider text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-variant font-body-sm text-on-surface">
                        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $__currentLoopData = $product->variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-surface-container-lowest transition-colors group">
                                    <td class="py-4 px-6">
                                        <div class="font-label-md text-primary"><?php echo e($product->name); ?></div>
                                        <div class="text-on-surface-variant mt-1"><?php echo e($variant->weight_grams); ?>g</div>
                                        <div class="text-[11px] text-outline mt-1 font-mono"><?php echo e($product->sku); ?></div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex justify-between mb-1">
                                            <span class="font-bold"><?php echo e($variant->stock_quantity); ?> pcs</span>
                                        </div>
                                        <div class="h-2 w-full bg-surface-variant rounded-full overflow-hidden flex">
                                            <div class="bg-accent h-full" style="width: <?php echo e(min(100, ($variant->stock_quantity / 500) * 100)); ?>%;"></div>
                                            <div class="bg-surface-dim h-full" style="width: <?php echo e(max(0, 100 - ($variant->stock_quantity / 500) * 100)); ?>%;"></div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <?php if($variant->stock_quantity < 50): ?>
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-error-container text-on-error-container border border-error/20">Menipis</span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-success/10 text-success border border-success/20">Aman</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center">
                                    <span class="material-symbols-outlined text-outline text-5xl mb-4 block">inventory_2</span>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada data stok.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-lg">
        <?php echo e($products->links()); ?>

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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/admin/stock/index.blade.php ENDPATH**/ ?>