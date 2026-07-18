<?php $__env->startSection('title', '403'); ?>
<?php $__env->startSection('content'); ?>
    <span class="material-symbols-outlined text-[80px] text-error mb-md" style="font-variation-settings: 'FILL' 1;">block</span>
    <h1 class="font-headline-md text-headline-md text-primary mb-sm">403</h1>
    <p class="font-body-md text-body-md text-on-surface-variant mb-lg">Anda tidak memiliki akses ke halaman ini.</p>
    <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-sm px-4 py-2 bg-brand-accent text-white rounded-lg hover:bg-brand-accent/90 transition-colors">
        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">home</span>
        Kembali ke Beranda
    </a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors.minimal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/user/Projects/pos-kopi-miring/resources/views/errors/403.blade.php ENDPATH**/ ?>