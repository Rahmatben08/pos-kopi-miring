<?php if (isset($component)) { $__componentOriginal6bad92b5b8d182b2c036e8714f678c56 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6bad92b5b8d182b2c036e8714f678c56 = $attributes; } ?>
<?php $component = App\View\Components\Layout\Seller::resolve(['title' => 'Stok Etalase'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.seller'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Seller::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .shadow-ambient { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .shadow-hover:hover { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
    </style>

    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-lg gap-4">
        <div>
            <h2 class="font-display-lg text-display-lg text-primary mb-2">Stok Etalase</h2>
            <div class="flex items-center text-on-surface-variant font-body-sm text-body-sm bg-surface-container py-1 px-3 rounded-full w-fit">
                <span class="material-symbols-outlined text-[16px] mr-2">sync</span>
                Terakhir diperbarui: Hari ini
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-md mb-lg">
        <div class="bg-surface-container-lowest p-md rounded-xl shadow-ambient shadow-hover transition-shadow flex items-center gap-md border border-outline-variant/30">
            <div class="bg-surface-container p-3 rounded-full text-secondary">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">inventory</span>
            </div>
            <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant mb-1 uppercase tracking-wider">Total Stok</p>
                <p class="font-headline-sm text-headline-sm text-primary"><?php echo e($products->sum(fn($p) => $p->variants->sum('stock_quantity'))); ?> pcs</p>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-md rounded-xl shadow-ambient shadow-hover transition-shadow flex items-center gap-md border border-outline-variant/30">
            <div class="bg-surface-container p-3 rounded-full text-secondary">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">category</span>
            </div>
            <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant mb-1 uppercase tracking-wider">Produk Aktif</p>
                <p class="font-headline-sm text-headline-sm text-primary"><?php echo e($products->count()); ?> jenis</p>
            </div>
        </div>
        <div class="bg-[#FFF4E5] p-md rounded-xl shadow-ambient shadow-hover transition-shadow flex items-center gap-md border border-accent/40 relative overflow-hidden">
            <div class="absolute right-0 top-0 w-16 h-16 bg-accent/10 rounded-bl-full"></div>
            <div class="bg-accent/20 p-3 rounded-full text-accent">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">warning</span>
            </div>
            <div class="z-10">
                <p class="font-label-sm text-label-sm text-on-surface-variant mb-1 uppercase tracking-wider">Stok Menipis</p>
                <p class="font-headline-sm text-headline-sm text-accent"><?php echo e($products->filter(fn($p) => $p->variants->contains(fn($v) => $v->stock_quantity < 50))->count()); ?> produk</p>
            </div>
        </div>
    </div>

    
    <div class="bg-surface-container-lowest rounded-xl shadow-ambient border border-outline-variant/30 overflow-hidden mb-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-surface-container text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider border-b border-outline-variant/50">
                        <th class="p-4 font-semibold w-12 text-center">No</th>
                        <th class="p-4 font-semibold">Nama Produk</th>
                        <th class="p-4 font-semibold">Varian</th>
                        <th class="p-4 font-semibold text-center">Stok</th>
                        <th class="p-4 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="text-body-sm font-body-sm text-on-surface divide-y divide-outline-variant/30">
                    <?php $no = 1; ?>
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $__currentLoopData = $product->variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-[#F0E8DA] transition-colors group cursor-pointer">
                                <td class="p-4 text-center text-on-surface-variant"><?php echo e($no++); ?></td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg overflow-hidden border border-outline-variant/30 bg-surface-container flex items-center justify-center">
                                            <?php $primaryImg = $product->primaryImage; ?>
                                            <?php if($primaryImg): ?>
                                                <?php
                                                    $imgPath = $primaryImg->path;
                                                    $imgUrl = str_starts_with($imgPath, 'http') ? $imgPath : Storage::url($imgPath);
                                                ?>
                                                <img src="<?php echo e($imgUrl); ?>" alt="" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <span class="material-symbols-outlined text-secondary">local_cafe</span>
                                            <?php endif; ?>
                                        </div>
                                        <span class="font-semibold text-primary"><?php echo e($product->name); ?></span>
                                    </div>
                                </td>
                                <td class="p-4 text-on-surface-variant"><?php echo e($variant->weight_grams); ?>g</td>
                                <td class="p-4 text-center font-semibold <?php echo e($variant->stock_quantity < 50 ? 'text-accent' : ''); ?>"><?php echo e($variant->stock_quantity); ?></td>
                                <td class="p-4">
                                    <?php if($variant->stock_quantity == 0): ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-error-container text-on-error-container border border-error/30">
                                            Habis
                                        </span>
                                    <?php elseif($variant->stock_quantity < 50): ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#FEF7E0] text-[#B06000] border border-[#FEEFC3]">
                                            Menipis
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#E6F4EA] text-[#137333] border border-[#CEEAD6]">
                                            Aman
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="p-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">inventory_2</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada stok produk.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($products->hasPages()): ?>
            <div class="px-6 py-4 border-t border-outline-variant/30 bg-surface-bright flex flex-col sm:flex-row justify-between items-center gap-4">
                <span class="text-body-sm font-body-sm text-on-surface-variant">
                    Menampilkan <span class="font-semibold text-primary"><?php echo e($products->firstItem()); ?>-<?php echo e($products->lastItem()); ?></span> dari <span class="font-semibold text-primary"><?php echo e($products->total()); ?></span> produk
                </span>
                <nav aria-label="Pagination" class="flex items-center gap-1">
                    <?php echo e($products->links()); ?>

                </nav>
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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/seller/stock/index.blade.php ENDPATH**/ ?>