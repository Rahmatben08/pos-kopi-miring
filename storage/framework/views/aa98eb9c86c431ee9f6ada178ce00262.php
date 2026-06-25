<div class="bg-brand-dark text-white shadow-xl w-[300px] flex-shrink-0 flex flex-col self-stretch">
    <div class="p-md border-b border-white/10 flex flex-col gap-base">
        <?php if (isset($component)) { $__componentOriginal6830481422104cbe47f159093da188b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6830481422104cbe47f159093da188b3 = $attributes; } ?>
<?php $component = App\View\Components\Navigation\SidebarAdminHeader::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.sidebar-admin-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Navigation\SidebarAdminHeader::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6830481422104cbe47f159093da188b3)): ?>
<?php $attributes = $__attributesOriginal6830481422104cbe47f159093da188b3; ?>
<?php unset($__attributesOriginal6830481422104cbe47f159093da188b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6830481422104cbe47f159093da188b3)): ?>
<?php $component = $__componentOriginal6830481422104cbe47f159093da188b3; ?>
<?php unset($__componentOriginal6830481422104cbe47f159093da188b3); ?>
<?php endif; ?>

        <div class="flex items-center gap-sm mt-xs p-base rounded-xl bg-white/5 hover:bg-white/10 transition-colors cursor-pointer">
            <div class="relative">
                <img
                    src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(auth()->user()->name)); ?>&background=C8892A&color=fff"
                    alt="<?php echo e(auth()->user()->name); ?>"
                    class="w-12 h-12 rounded-full object-cover border-2 border-brand-accent/50"
                >
                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-brand-dark"></div>
            </div>
            <div class="flex flex-col">
                <span class="font-label-md text-label-md text-white"><?php echo e(auth()->user()->name); ?></span>
                <span class="font-label-sm text-label-sm text-brand-coral bg-brand-coral/10 px-2 py-0.5 rounded-full mt-1 w-fit border border-brand-coral/20">
                    <?php echo e(auth()->user()->role->label()); ?>

                </span>
            </div>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto py-sm px-base flex flex-col gap-md custom-scrollbar">
        <?php echo e($slot); ?>

    </nav>

    <div class="mt-auto p-base border-t border-white/10 bg-black/20">
        <a href="#" class="flex items-center gap-sm px-sm py-2 rounded-lg text-white/70 hover:text-white hover:bg-white/5 transition-colors group">
            <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'settings','class' => 'text-[20px]'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
            <span class="font-label-md text-label-md">Pengaturan</span>
        </a>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="flex items-center gap-sm px-sm py-2 rounded-lg text-error hover:bg-error/10 transition-colors w-full mt-xs">
                <?php if (isset($component)) { $__componentOriginal025ff14ab74f8234b5455f3570ad38e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal025ff14ab74f8234b5455f3570ad38e8 = $attributes; } ?>
<?php $component = App\View\Components\Icons\Icon::resolve(['name' => 'logout','class' => 'text-[20px]'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                <span class="font-label-md text-label-md">Keluar</span>
            </button>
        </form>
    </div>
</div>
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/components/navigation/sidebar-admin.blade.php ENDPATH**/ ?>