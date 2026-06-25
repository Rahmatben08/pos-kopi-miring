<?php if (isset($component)) { $__componentOriginal5ac366728813be882195f7eca26527ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ac366728813be882195f7eca26527ba = $attributes; } ?>
<?php $component = App\View\Components\Layout\Admin::resolve(['title' => 'Produk'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Admin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .ambient-shadow {
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
        .ambient-shadow-hover:hover {
            box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12);
        }
    </style>

    <div x-data="{ showModal: false }">
        
        <div class="flex justify-between items-end mb-lg">
            <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2">Inventory Management</p>
                <h2 class="font-headline-md text-headline-md text-primary-container">Master Data Produk</h2>
            </div>
            <button class="bg-accent hover:bg-accent/90 text-white px-6 py-3 rounded flex items-center gap-2 font-label-md transition-colors" @click="showModal = true">
                <span class="material-symbols-outlined text-[20px]">add</span>
                Tambah Produk
            </button>
        </div>

        
        <form action="<?php echo e(route('admin.products.index')); ?>" method="GET" class="bg-surface-container-lowest rounded-xl p-md ambient-shadow mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
            
            <div class="flex gap-2 overflow-x-auto w-full md:w-auto pb-2 md:pb-0">
                <button type="submit" name="category" value="" class="px-4 py-2 rounded-full <?php echo e(!request('category') ? 'bg-primary-container text-white' : 'bg-surface-variant text-on-surface hover:bg-outline-variant'); ?> transition-colors font-label-sm whitespace-nowrap">Semua</button>
                <button type="submit" name="category" value="arabika" class="px-4 py-2 rounded-full <?php echo e(request('category') === 'arabika' ? 'bg-primary-container text-white' : 'bg-surface-variant text-on-surface hover:bg-outline-variant'); ?> transition-colors font-label-sm whitespace-nowrap">Arabika</button>
                <button type="submit" name="category" value="robusta" class="px-4 py-2 rounded-full <?php echo e(request('category') === 'robusta' ? 'bg-primary-container text-white' : 'bg-surface-variant text-on-surface hover:bg-outline-variant'); ?> transition-colors font-label-sm whitespace-nowrap">Robusta</button>
                <button type="submit" name="category" value="blend" class="px-4 py-2 rounded-full <?php echo e(request('category') === 'blend' ? 'bg-primary-container text-white' : 'bg-surface-variant text-on-surface hover:bg-outline-variant'); ?> transition-colors font-label-sm whitespace-nowrap">Blend</button>
            </div>
            
            <div class="relative w-full md:w-80">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input name="search" value="<?php echo e(request('search')); ?>" class="w-full pl-10 pr-4 py-2 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm font-body-sm placeholder:text-outline transition-all" placeholder="Cari nama produk, SKU..." type="text"/>
            </div>
        </form>

        
        <div class="bg-surface-container-lowest rounded-xl ambient-shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-surface-variant">
                            <th class="p-4 font-label-sm text-on-surface-variant w-16">Foto</th>
                            <th class="p-4 font-label-sm text-on-surface-variant">Nama Produk</th>
                            <th class="p-4 font-label-sm text-on-surface-variant">Kategori</th>
                            <th class="p-4 font-label-sm text-on-surface-variant">Varian</th>
                            <th class="p-4 font-label-sm text-on-surface-variant text-right">Harga Jual</th>
                            <th class="p-4 font-label-sm text-on-surface-variant text-right">HPP</th>
                            <th class="p-4 font-label-sm text-on-surface-variant text-center">Margin %</th>
                            <th class="p-4 font-label-sm text-on-surface-variant text-center">Status</th>
                            <th class="p-4 font-label-sm text-on-surface-variant text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="font-body-sm text-on-surface divide-y divide-surface-variant">
                        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-surface-bright/50 transition-colors group">
                                
                                <td class="p-4">
                                    <div class="w-12 h-12 rounded bg-surface-container overflow-hidden border border-outline-variant flex items-center justify-center">
                                        <?php $primaryImg = $product->primaryImage; ?>
                                        <?php if($primaryImg): ?>
                                            <?php
                                                $imgPath = $primaryImg->path;
                                                $imgUrl = str_starts_with($imgPath, 'http') ? $imgPath : Storage::url($imgPath);
                                            ?>
                                            <img src="<?php echo e($imgUrl); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <span class="material-symbols-outlined text-outline">image</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                
                                <td class="p-4">
                                    <p class="font-label-md text-primary-container mb-0.5"><?php echo e($product->name); ?></p>
                                    <p class="text-[12px] text-outline">SKU: <?php echo e($product->sku); ?></p>
                                </td>
                                
                                <td class="p-4"><?php echo e(ucfirst($product->category->value)); ?></td>
                                
                                <td class="p-4">
                                    <div class="flex flex-col gap-1">
                                        <?php $__currentLoopData = $product->variants->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="bg-surface-container px-2 py-0.5 rounded text-[11px] text-on-surface-variant inline-block w-fit"><?php echo e($variant->weight_grams); ?>g</span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($product->variants->count() > 2): ?>
                                            <span class="text-[11px] text-outline">+<?php echo e($product->variants->count() - 2); ?> lainnya</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                
                                <td class="p-4 text-right">
                                    <div class="flex flex-col gap-1">
                                        <?php $__currentLoopData = $product->variants->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span>Rp <?php echo e(number_format($variant->selling_price, 0, ',', '.')); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </td>
                                
                                <td class="p-4 text-right">
                                    <div class="flex flex-col gap-1">
                                        <?php $__currentLoopData = $product->variants->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="text-outline-variant">Rp <?php echo e(number_format($variant->hpp, 0, ',', '.')); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </td>
                                
                                <td class="p-4 text-center">
                                    <div class="flex flex-col gap-1 items-center">
                                        <?php $__currentLoopData = $product->variants->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $margin = $variant->hpp > 0 ? round((($variant->selling_price - $variant->hpp) / $variant->hpp) * 100, 1) : 0;
                                                $marginClass = $margin >= 25 ? 'text-emerald-600 bg-emerald-50' : ($margin >= 15 ? 'text-amber-600 bg-amber-50' : 'text-error bg-error-container/50');
                                            ?>
                                            <span class="<?php echo e($marginClass); ?> font-label-sm px-2 py-0.5 rounded"><?php echo e($margin); ?>%</span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </td>
                                
                                <td class="p-4 text-center">
                                    <span class="inline-flex items-center gap-1.5 <?php echo e($product->is_active ? 'bg-[#e6f4ea] text-[#137333] border-[#ceead6]' : 'bg-surface-variant text-on-surface-variant border-outline-variant'); ?> px-2.5 py-1 rounded-full text-[12px] font-medium border">
                                        <span class="w-1.5 h-1.5 rounded-full <?php echo e($product->is_active ? 'bg-[#137333]' : 'bg-outline'); ?>"></span>
                                        <?php echo e($product->is_active ? 'Aktif' : 'Nonaktif'); ?>

                                    </span>
                                </td>
                                
                                <td class="p-4 text-right">
                                    <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="<?php echo e(route('admin.products.show', $product)); ?>" class="p-1.5 text-on-surface-variant hover:text-primary-container hover:bg-surface-container rounded transition-colors" title="View">
                                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                                        </a>
                                        <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="p-1.5 text-on-surface-variant hover:text-accent hover:bg-surface-container rounded transition-colors" title="Edit">
                                            <span class="material-symbols-outlined text-[20px]">edit</span>
                                        </a>
                                        <form action="<?php echo e(route('admin.products.destroy', $product)); ?>" method="POST" onsubmit="return confirm('Hapus produk ini?')" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error/10 rounded transition-colors" title="Delete">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                                    Belum ada produk.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-md">
            <?php echo e($products->links()); ?>

        </div>

        
        <?php if (isset($component)) { $__componentOriginal55e829ebdd54b88257bbb255c523dd0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal55e829ebdd54b88257bbb255c523dd0b = $attributes; } ?>
<?php $component = App\View\Components\Ui\Modal::resolve(['title' => 'Tambah Produk Cepat'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Modal::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-show' => 'showModal','@close' => 'showModal = false']); ?>
            <form action="<?php echo e(route('admin.products.quick-store')); ?>" method="POST" class="space-y-md">
                <?php echo csrf_field(); ?>
                <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'sku','label' => 'SKU','placeholder' => 'KOP-001','required' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $attributes = $__attributesOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__attributesOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $component = $__componentOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__componentOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'name','label' => 'Nama Produk','placeholder' => 'Kopi Arabika Gayo','required' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $attributes = $__attributesOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__attributesOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $component = $__componentOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__componentOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalf80305065c9e318433e537a6c6643e16 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf80305065c9e318433e537a6c6643e16 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Select::resolve(['name' => 'category','label' => 'Kategori','options' => [
                        'arabika' => 'Arabika',
                        'robusta' => 'Robusta',
                        'blend' => 'Blend',
                    ],'required' => true] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Select::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf80305065c9e318433e537a6c6643e16)): ?>
<?php $attributes = $__attributesOriginalf80305065c9e318433e537a6c6643e16; ?>
<?php unset($__attributesOriginalf80305065c9e318433e537a6c6643e16); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf80305065c9e318433e537a6c6643e16)): ?>
<?php $component = $__componentOriginalf80305065c9e318433e537a6c6643e16; ?>
<?php unset($__componentOriginalf80305065c9e318433e537a6c6643e16); ?>
<?php endif; ?>
                <div class="grid grid-cols-2 gap-sm">
                    <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'variants[0][weight_grams]','label' => 'Berat (gram)','type' => 'number','placeholder' => '250'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $attributes = $__attributesOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__attributesOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $component = $__componentOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__componentOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'variants[0][stock_quantity]','label' => 'Stok','type' => 'number','placeholder' => '100'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $attributes = $__attributesOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__attributesOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $component = $__componentOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__componentOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
                </div>
                <div class="grid grid-cols-2 gap-sm">
                    <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'variants[0][hpp]','label' => 'HPP','type' => 'number','placeholder' => '50000'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $attributes = $__attributesOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__attributesOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $component = $__componentOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__componentOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal380f71552d26da11981188819389cf5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal380f71552d26da11981188819389cf5c = $attributes; } ?>
<?php $component = App\View\Components\Ui\Input::resolve(['name' => 'variants[0][selling_price]','label' => 'Harga Jual','type' => 'number','placeholder' => '75000'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $attributes = $__attributesOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__attributesOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal380f71552d26da11981188819389cf5c)): ?>
<?php $component = $__componentOriginal380f71552d26da11981188819389cf5c; ?>
<?php unset($__componentOriginal380f71552d26da11981188819389cf5c); ?>
<?php endif; ?>
                </div>
                <div class="flex justify-end gap-sm pt-sm">
                    <?php if (isset($component)) { $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Button::resolve(['variant' => 'ghost','type' => 'button'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['@click' => 'showModal = false']); ?>Batal <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $attributes = $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $component = $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Button::resolve(['variant' => 'primary','type' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Simpan <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $attributes = $__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__attributesOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3)): ?>
<?php $component = $__componentOriginal238d5211cc9d80261ec96f21f6b79bb3; ?>
<?php unset($__componentOriginal238d5211cc9d80261ec96f21f6b79bb3); ?>
<?php endif; ?>
                </div>
            </form>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal55e829ebdd54b88257bbb255c523dd0b)): ?>
<?php $attributes = $__attributesOriginal55e829ebdd54b88257bbb255c523dd0b; ?>
<?php unset($__attributesOriginal55e829ebdd54b88257bbb255c523dd0b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal55e829ebdd54b88257bbb255c523dd0b)): ?>
<?php $component = $__componentOriginal55e829ebdd54b88257bbb255c523dd0b; ?>
<?php unset($__componentOriginal55e829ebdd54b88257bbb255c523dd0b); ?>
<?php endif; ?>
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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/admin/products/index.blade.php ENDPATH**/ ?>