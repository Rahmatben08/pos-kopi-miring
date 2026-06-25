<?php if (isset($component)) { $__componentOriginal5ac366728813be882195f7eca26527ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ac366728813be882195f7eca26527ba = $attributes; } ?>
<?php $component = App\View\Components\Layout\Admin::resolve(['title' => 'Audit Log'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Admin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <main class="flex-1 p-margin-mobile md:p-margin-desktop bg-surface-container-lowest min-h-screen">
        
        <header class="mb-lg flex justify-between items-end border-b border-surface-variant pb-md">
            <div>
                <h2 class="font-display-lg text-headline-md text-on-surface mb-2">Audit Log Sistem</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Review detailed system interactions, configuration changes, and security events.</p>
            </div>
            <div class="flex items-center gap-3">
                <button class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
            </div>
        </header>

        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-lg">
            
            <div class="bg-surface-container-low rounded-2xl p-md shadow-level-1 hover:shadow-level-2 transition-shadow duration-300 border border-surface-variant/50">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center">
                        <span class="material-symbols-outlined">article</span>
                    </div>
                    <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Log Entries Today</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-headline-sm text-display-lg-mobile text-on-surface"><?php echo e($logs->total()); ?></span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">entries</span>
                </div>
            </div>

            
            <div class="bg-surface-container-low rounded-2xl p-md shadow-level-1 hover:shadow-level-2 transition-shadow duration-300 border border-surface-variant/50 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-32 h-32 bg-error-container/20 rounded-bl-full -mr-10 -mt-10"></div>
                <div class="flex items-center gap-3 mb-4 relative z-10">
                    <div class="w-10 h-10 rounded-full bg-error-container text-on-error-container flex items-center justify-center">
                        <span class="material-symbols-outlined">gpp_bad</span>
                    </div>
                    <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Critical Events</span>
                </div>
                <div class="flex items-baseline gap-2 relative z-10">
                    <span class="font-headline-sm text-display-lg-mobile text-error">0</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">events</span>
                </div>
            </div>

            
            <div class="bg-surface-container-low rounded-2xl p-md shadow-level-1 hover:shadow-level-2 transition-shadow duration-300 border border-surface-variant/50">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center">
                        <span class="material-symbols-outlined">group</span>
                    </div>
                    <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Active Users</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-headline-sm text-display-lg-mobile text-on-surface"><?php echo e($logs->pluck('user_id')->unique()->count()); ?></span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">users</span>
                </div>
            </div>
        </div>

        
        <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve(['padding' => 'none'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
            <table class="w-full text-left">
                <thead class="bg-surface-container-low border-b border-outline-variant/30">
                    <tr>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Waktu</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">User</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Aksi</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Model</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-surface-container-low transition-colors border-l-4 <?php echo e($log->user?->role === 'super_admin' ? 'border-purple-500' : ($log->user?->role === 'admin' ? 'border-orange-500' : 'border-green-500')); ?>">
                            <td class="px-4 py-3 font-body-sm text-body-sm"><?php echo e($log->created_at->format('d M Y H:i')); ?></td>
                            <td class="px-4 py-3 font-label-md text-label-md"><?php echo e($log->user?->name ?? 'System'); ?></td>
                            <td class="px-4 py-3">
                                <?php if (isset($component)) { $__componentOriginal1ed410a8a98c5bef16bedf3004907725 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1ed410a8a98c5bef16bedf3004907725 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Badge::resolve(['size' => 'sm','variant' => $log->action === 'delete' ? 'error' : ($log->action === 'create' ? 'success' : 'warning')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Badge::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?><?php echo e($log->action); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1ed410a8a98c5bef16bedf3004907725)): ?>
<?php $attributes = $__attributesOriginal1ed410a8a98c5bef16bedf3004907725; ?>
<?php unset($__attributesOriginal1ed410a8a98c5bef16bedf3004907725); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1ed410a8a98c5bef16bedf3004907725)): ?>
<?php $component = $__componentOriginal1ed410a8a98c5bef16bedf3004907725; ?>
<?php unset($__componentOriginal1ed410a8a98c5bef16bedf3004907725); ?>
<?php endif; ?>
                            </td>
                            <td class="px-4 py-3 font-body-sm text-body-sm text-on-surface-variant"><?php echo e(class_basename($log->model_type)); ?></td>
                            <td class="px-4 py-3">
                                <button class="text-brand-gold hover:text-brand-gold/80 transition-colors" onclick="this.parentElement.parentElement.classList.toggle('expanded')">
                                    <span class="material-symbols-outlined expand-icon transition-transform">expand_more</span>
                                </button>
                            </td>
                        </tr>
                        <tr class="json-detail">
                            <td colspan="5" class="px-4 py-3 bg-surface-container-lowest">
                                <pre class="text-xs text-on-surface-variant overflow-x-auto"><?php echo e(json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></pre>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                                Belum ada log aktivitas.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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

        <div class="mt-md">
            <?php echo e($logs->links()); ?>

        </div>
    </main>

    <style>
        .json-detail {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        .expanded .json-detail {
            max-height: 500px;
        }
        .expanded .expand-icon {
            transform: rotate(180deg);
        }
    </style>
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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/admin/audit-log.blade.php ENDPATH**/ ?>