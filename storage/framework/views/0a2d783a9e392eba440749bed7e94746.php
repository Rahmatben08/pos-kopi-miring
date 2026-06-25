<?php if (isset($component)) { $__componentOriginal5ac366728813be882195f7eca26527ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ac366728813be882195f7eca26527ba = $attributes; } ?>
<?php $component = App\View\Components\Layout\Admin::resolve(['title' => 'Kopi Pengganti'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Admin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .depth-1 {
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
        .depth-2:hover {
            box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12);
            transform: translateY(-2px);
        }
    </style>

    <main class="flex-1 md:ml-64 h-screen overflow-y-auto w-full">
        <div class="max-w-[1200px] mx-auto px-margin-mobile md:px-margin-desktop py-lg pb-xl">
            
            <header class="mb-xl">
                <nav aria-label="Breadcrumb" class="flex text-body-sm text-outline mb-2">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="hover:text-primary transition-colors">Dashboard</a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                                <a href="<?php echo e(route('admin.production.replacement')); ?>" class="hover:text-primary transition-colors">Penggantian</a>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                                <span class="text-on-surface">Proses Kopi Pengganti</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h2 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary tracking-tight">Proses Kopi Pengganti</h2>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
                
                <div class="lg:col-span-2 space-y-lg">
                    
                    <section>
                        <h3 class="font-headline-md text-headline-md text-primary mb-md">Sedang Diproses</h3>
                        <?php if($activeRequest ?? null): ?>
                            <div class="bg-white rounded-xl depth-1 p-md relative overflow-hidden border-l-4 border-accent">
                                
                                <div class="absolute -right-10 -top-10 opacity-5 pointer-events-none">
                                    <span class="material-symbols-outlined text-[120px]" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                                </div>
                                <div class="flex justify-between items-start mb-6">
                                    <div>
                                        <div class="flex items-center gap-3 mb-2">
                                            <span class="font-label-sm text-label-sm bg-secondary-container text-on-secondary-container px-2 py-1 rounded-full uppercase tracking-widest">Active Task</span>
                                            <span class="font-label-md text-label-md text-outline">REQ-<?php echo e(str_pad($activeRequest->id, 4, '0', STR_PAD_LEFT)); ?></span>
                                        </div>
                                        <h4 class="font-headline-sm text-headline-sm text-on-surface"><?php echo e($activeRequest->variant->product->name ?? 'Produk'); ?> <?php echo e($activeRequest->variant->weight_grams ?? 0); ?>g</h4>
                                        <p class="font-body-sm text-body-sm text-outline mt-1">Source: Admin Operasional • Return: <?php echo e($activeRequest->return->seller->name ?? 'Seller'); ?></p>
                                    </div>
                                    <div class="bg-surface-variant p-2 rounded-lg">
                                        <span class="material-symbols-outlined text-secondary">autorenew</span>
                                    </div>
                                </div>
                                <form action="<?php echo e(route('admin.production.replacement.complete', $activeRequest->id)); ?>" method="POST" class="space-y-6">
                                    <?php echo csrf_field(); ?>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                                        <div>
                                            <label class="block font-label-md text-label-md text-on-surface mb-2" for="actual-qty">Actual Quantity Prepared (pcs)</label>
                                            <input name="actual_quantity" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary transition-all text-body-md" id="actual-qty" min="1" type="number" value="<?php echo e($activeRequest->quantity); ?>" required/>
                                        </div>
                                        <div>
                                            <label class="block font-label-md text-label-md text-on-surface mb-2" for="ready-date">Estimated Ready Date</label>
                                            <div class="relative">
                                                <input name="ready_date" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary transition-all text-body-md" id="ready-date" type="date" value="<?php echo e(now()->addDays(3)->format('Y-m-d')); ?>" required/>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block font-label-md text-label-md text-on-surface mb-2" for="production-notes">Production Notes</label>
                                        <textarea name="production_notes" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary transition-all text-body-md placeholder-outline-variant" id="production-notes" placeholder="Add any details regarding roasting batch, packaging adjustments..." rows="3"></textarea>
                                    </div>
                                    <div class="flex justify-end pt-4 border-t border-surface-variant">
                                        <button class="bg-accent hover:bg-accent/90 text-white font-label-md text-label-md py-3 px-6 rounded-lg transition-colors flex items-center gap-2" type="submit">
                                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                            Tandai Selesai
                                        </button>
                                    </div>
                                </form>
                            </div>
                        <?php else: ?>
                            <div class="bg-white rounded-xl depth-1 p-md text-center">
                                <span class="material-symbols-outlined text-[64px] text-outline mb-4">task_alt</span>
                                <p class="font-body-md text-body-md text-on-surface-variant">Tidak ada tugas yang sedang diproses.</p>
                            </div>
                        <?php endif; ?>
                    </section>

                    
                    <section>
                        <div class="flex justify-between items-end mb-md">
                            <h3 class="font-headline-md text-headline-md text-primary">Permintaan Baru</h3>
                            <span class="font-label-sm text-label-sm text-outline"><?php echo e($pendingRequests->count()); ?> items waiting</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                            <?php $__empty_1 = true; $__currentLoopData = $pendingRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                
                                <div class="bg-white rounded-xl depth-1 p-md depth-2 transition-all cursor-pointer border border-transparent hover:border-outline-variant flex flex-col h-full relative">
                                    <?php if($request->is_urgent): ?>
                                        <div class="absolute top-0 right-0 w-16 h-16 overflow-hidden rounded-tr-xl">
                                            <div class="bg-error text-on-error font-label-sm text-[10px] uppercase py-1 text-center rotate-45 transform origin-bottom-left translate-x-[18px] -translate-y-[8px] w-24">Urgent</div>
                                        </div>
                                    <?php endif; ?>
                                    <div class="mb-4 pr-6">
                                        <span class="font-label-sm text-label-sm text-outline block mb-1">REQ-<?php echo e(str_pad($request->id, 4, '0', STR_PAD_LEFT)); ?></span>
                                        <h4 class="font-headline-sm text-headline-sm text-on-surface line-clamp-1"><?php echo e($request->variant->product->name ?? 'Produk'); ?> <?php echo e($request->variant->weight_grams ?? 0); ?>g</h4>
                                        <p class="font-body-sm text-body-sm text-secondary mt-1">× <?php echo e($request->quantity); ?> pcs</p>
                                    </div>
                                    <div class="space-y-2 mb-6 flex-1">
                                        <div class="flex items-start gap-2">
                                            <span class="material-symbols-outlined text-[18px] text-outline mt-0.5">storefront</span>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1"><span class="font-medium text-on-surface">Return:</span> <?php echo e($request->return->seller->name ?? 'Seller'); ?></p>
                                        </div>
                                        <div class="flex items-start gap-2">
                                            <span class="material-symbols-outlined text-[18px] text-outline mt-0.5">report</span>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2"><span class="font-medium text-on-surface">Reason:</span> <?php echo e($request->reason); ?></p>
                                        </div>
                                    </div>
                                    <div class="flex justify-end">
                                        <a href="<?php echo e(route('admin.production.replacement.process', $request->id)); ?>" class="bg-primary text-on-primary font-label-md text-label-md py-2 px-4 rounded-lg hover:bg-primary/90 transition-colors flex items-center gap-2">
                                            <span class="material-symbols-outlined text-[18px]">play_arrow</span>
                                            Proses
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="col-span-2 bg-white rounded-xl depth-1 p-md text-center">
                                    <span class="material-symbols-outlined text-[48px] text-outline mb-2">inbox</span>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada permintaan pengganti baru.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>

                
                <div class="lg:col-span-1">
                    <section>
                        <h3 class="font-headline-md text-headline-md text-primary mb-md">Riwayat Selesai</h3>
                        <div class="space-y-md">
                            <?php $__empty_1 = true; $__currentLoopData = $completedRequests->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="bg-surface-container-low rounded-lg p-4 border-l-4 border-success">
                                    <div class="flex items-start gap-3">
                                        <div class="bg-success/10 p-2 rounded-lg">
                                            <span class="material-symbols-outlined text-success">check_circle</span>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-label-sm text-label-sm text-outline mb-1">REQ-<?php echo e(str_pad($request->id, 4, '0', STR_PAD_LEFT)); ?></p>
                                            <h4 class="font-body-md text-body-md text-on-surface font-medium line-clamp-1"><?php echo e($request->variant->product->name ?? 'Produk'); ?></h4>
                                            <p class="font-body-sm text-body-sm text-outline mt-1"><?php echo e($request->completed_at->diffForHumans()); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="bg-surface-container-low rounded-lg p-4 text-center">
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>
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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/admin/production/replacement.blade.php ENDPATH**/ ?>