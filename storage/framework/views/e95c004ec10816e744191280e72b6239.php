<?php if (isset($component)) { $__componentOriginal5ac366728813be882195f7eca26527ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ac366728813be882195f7eca26527ba = $attributes; } ?>
<?php $component = App\View\Components\Layout\Admin::resolve(['title' => 'Manajemen User'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Admin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .shadow-ambient { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
    </style>

    
    <header class="mb-lg flex justify-between items-end border-b border-surface-variant pb-md">
        <div>
            <h2 class="font-headline-md text-headline-md text-on-surface mb-2">Manajemen User</h2>
            <p class="font-body-md text-on-surface-variant">Buat, kelola, dan verifikasi akun pengguna sistem.</p>
        </div>
        <a href="<?php echo e(route('admin.sellers.pending')); ?>" class="px-4 py-2.5 bg-primary text-on-primary rounded-lg hover:bg-opacity-95 transition-colors font-label-md text-label-md flex items-center gap-2 shadow-sm">
            <span class="material-symbols-outlined">person_add</span>
            Pendaftaran Seller
        </a>
    </header>

    
    <?php
        $totalUsers = $users->total();
        $sellerCount = $users->where('role', 'seller')->count();
        $produksiCount = $users->where('role', 'produksi')->count();
        $adminCount = $users->whereIn('role', ['super_admin', 'admin', 'manager'])->count();
    ?>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-lg">
        <div class="bg-surface-container-low border border-surface-variant/50 rounded-2xl p-md">
            <span class="text-on-surface-variant font-label-md text-label-sm uppercase tracking-wider block mb-2">Total Akun</span>
            <span class="font-headline-sm text-headline-sm text-primary font-bold"><?php echo e(number_format($totalUsers)); ?></span>
        </div>
        <div class="bg-surface-container-low border border-surface-variant/50 rounded-2xl p-md">
            <span class="text-on-surface-variant font-label-md text-label-sm uppercase tracking-wider block mb-2">Seller Terdaftar</span>
            <span class="font-headline-sm text-headline-sm text-secondary font-bold"><?php echo e($sellerCount); ?></span>
        </div>
        <div class="bg-surface-container-low border border-surface-variant/50 rounded-2xl p-md">
            <span class="text-on-surface-variant font-label-md text-label-sm uppercase tracking-wider block mb-2">Tim Produksi</span>
            <span class="font-headline-sm text-headline-sm text-success font-bold"><?php echo e($produksiCount); ?></span>
        </div>
        <div class="bg-surface-container-low border border-surface-variant/50 rounded-2xl p-md">
            <span class="text-on-surface-variant font-label-md text-label-sm uppercase tracking-wider block mb-2">Admin & Manajer</span>
            <span class="font-headline-sm text-headline-sm text-accent font-bold"><?php echo e($adminCount); ?></span>
        </div>
    </div>

    
    <form action="<?php echo e(route('admin.users.index')); ?>" method="GET" class="bg-surface-container-lowest rounded-xl p-4 shadow-ambient border border-surface-variant mb-gutter flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 flex-1">
            <div class="relative w-64">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="w-full pl-10 pr-4 py-2 bg-surface-container border border-outline-variant rounded-lg font-body-sm text-body-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" placeholder="Cari nama atau email..." />
            </div>
            <select name="role" class="px-4 py-2 border border-outline-variant bg-transparent rounded-lg font-body-sm text-body-sm text-on-surface-variant focus:outline-none focus:border-primary transition-colors cursor-pointer">
                <option value="">Semua Peran</option>
                <option value="super_admin" <?php if(request('role') === 'super_admin'): echo 'selected'; endif; ?>>Super Admin</option>
                <option value="admin" <?php if(request('role') === 'admin'): echo 'selected'; endif; ?>>Admin Operasional</option>
                <option value="manager" <?php if(request('role') === 'manager'): echo 'selected'; endif; ?>>Eksekutif Manajer</option>
                <option value="produksi" <?php if(request('role') === 'produksi'): echo 'selected'; endif; ?>>Tim Produksi</option>
                <option value="seller" <?php if(request('role') === 'seller'): echo 'selected'; endif; ?>>Seller</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-accent text-white rounded-lg font-label-sm hover:bg-accent/90 transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[16px]">filter_list</span>
                Filter
            </button>
        </div>
    </form>

    
    <div class="bg-surface-container-lowest rounded-2xl border border-surface-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low border-b border-surface-variant font-label-md text-label-sm text-on-surface-variant uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Nama Pengguna</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Peran (Role)</th>
                        <th class="py-3 px-4">Tanggal Bergabung</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="font-body-sm text-body-sm divide-y divide-surface-variant">
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-surface-container/50 transition-colors">
                            <td class="py-3 px-4 font-semibold text-on-surface"><?php echo e($user->name); ?></td>
                            <td class="py-3 px-4 text-on-surface-variant"><?php echo e($user->email); ?></td>
                            <td class="py-3 px-4">
                                <?php
                                    $roleColors = [
                                        'super_admin' => 'bg-purple-100 text-purple-800',
                                        'admin' => 'bg-orange-100 text-orange-800',
                                        'manager' => 'bg-blue-100 text-blue-800',
                                        'produksi' => 'bg-green-100 text-green-800',
                                        'seller' => 'bg-accent/20 text-accent',
                                    ];
                                ?>
                                <span class="px-2 py-1 <?php echo e($roleColors[$user->role->value] ?? 'bg-gray-100 text-gray-800'); ?> rounded-full text-[11px] font-semibold uppercase"><?php echo e($user->role->label()); ?></span>
                            </td>
                            <td class="py-3 px-4 text-on-surface-variant"><?php echo e($user->created_at->format('d M Y')); ?></td>
                            <td class="py-3 px-4">
                                <?php if($user->status->value === 'active'): ?>
                                    <span class="flex items-center gap-1.5 text-success font-semibold">
                                        <span class="w-2 h-2 bg-success rounded-full"></span> Aktif
                                    </span>
                                <?php elseif($user->status->value === 'pending'): ?>
                                    <span class="flex items-center gap-1.5 text-warning font-semibold">
                                        <span class="w-2 h-2 bg-warning rounded-full"></span> Pending
                                    </span>
                                <?php else: ?>
                                    <span class="flex items-center gap-1.5 text-error font-semibold">
                                        <span class="w-2 h-2 bg-error rounded-full"></span> Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <a href="<?php echo e(route('admin.users.show', $user)); ?>" class="text-primary hover:text-accent font-semibold">Lihat</a>
                                    <?php if($user->id !== auth()->id()): ?>
                                        <form action="<?php echo e(route('admin.users.destroy', $user)); ?>" method="POST" onsubmit="return confirm('Hapus user ini?')" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="text-error hover:text-error/80 font-semibold">Hapus</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">person_off</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada user.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-lg">
        <?php echo e($users->links()); ?>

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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/admin/users/index.blade.php ENDPATH**/ ?>