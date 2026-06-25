<?php if (isset($component)) { $__componentOriginal5ac366728813be882195f7eca26527ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ac366728813be882195f7eca26527ba = $attributes; } ?>
<?php $component = App\View\Components\Layout\Admin::resolve(['title' => 'Batch Produksi'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Admin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <main class="flex-1 p-margin-mobile md:p-margin-desktop min-h-screen flex flex-col gap-lg bg-background">
        <div class="max-w-3xl mx-auto w-full bg-white border border-outline-variant rounded-2xl shadow-level-1 p-md md:p-lg">
            <h2 class="font-headline-sm text-headline-sm text-primary mb-md pb-sm border-b border-outline-variant">Form Registrasi Batch Roasting</h2>
            
            <form action="<?php echo e(route('admin.production.store')); ?>" method="POST" class="flex flex-col gap-md" id="batchForm">
                <?php echo csrf_field(); ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Kode Batch</label>
                        <input type="text" value="PRD-<?php echo e(now()->format('Ymd')); ?>-<?php echo e(str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT)); ?>" disabled class="w-full bg-surface-container-low border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm text-on-surface-variant font-mono cursor-not-allowed"/>
                    </div>
                    
                    
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Tanggal Sangrai</label>
                        <input type="date" name="roasting_date" value="<?php echo e(now()->format('Y-m-d')); ?>" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary" required/>
                    </div>
                </div>

                
                <div>
                    <label class="block text-label-sm font-label-md text-primary mb-2">Nama Produk / Jenis Kopi</label>
                    <select name="product_id" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer" required>
                        <option value="">Pilih produk...</option>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($product->id); ?>"><?php echo e($product->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Berat Green Bean (Bahan Baku) (kg)</label>
                        <input type="number" name="green_bean_weight" min="1" max="500" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary" required/>
                    </div>
                    
                    
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Estimasi Roasted Output (Target) (kg)</label>
                        <input type="number" name="estimated_output" min="1" max="500" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary" required/>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Profil Roasting</label>
                        <select name="roast_profile" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer" required>
                            <option value="">Pilih profil...</option>
                            <option value="espresso">Espresso Roast</option>
                            <option value="medium">Medium Roast</option>
                            <option value="light">Light Roast</option>
                            <option value="dark">Dark Roast</option>
                        </select>
                    </div>
                    
                    
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Operator Roaster</label>
                        <input type="text" name="operator" value="<?php echo e(auth()->user()->name); ?>" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary" required/>
                    </div>
                </div>

                
                <div>
                    <label class="block text-label-sm font-label-md text-primary mb-2">Catatan / Parameter Tambahan</label>
                    <textarea name="notes" rows="3" placeholder="Suhu awal roasting 200°C, estimasi durasi sangrai 12-15 menit..." class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary"></textarea>
                </div>

                
                <div class="flex justify-end gap-sm border-t border-outline-variant pt-md mt-sm">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-md py-sm border border-outline rounded-lg text-primary hover:bg-surface-container-low font-label-md text-label-md transition-colors">Batal</a>
                    <button type="submit" class="px-md py-sm bg-primary text-on-primary rounded-lg hover:bg-opacity-90 font-label-md text-label-md shadow-sm transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined">rocket_launch</span>
                        Mulai Roasting Batch
                    </button>
                </div>
            </form>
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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/admin/production/batch.blade.php ENDPATH**/ ?>