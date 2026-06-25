<?php if (isset($component)) { $__componentOriginal5ac366728813be882195f7eca26527ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ac366728813be882195f7eca26527ba = $attributes; } ?>
<?php $component = App\View\Components\Layout\Admin::resolve(['title' => 'Laporan Keuangan'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\Admin::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
        .progress-ring__circle {
            transition: stroke-dashoffset 0.35s;
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
        }
    </style>

    
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-end mb-xl gap-6">
        <div>
            <h1 class="font-headline-md text-headline-md text-primary mb-2">Laporan Keuangan</h1>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-xl">Pantau kesehatan finansial dan performa distribusi</p>
        </div>
        <form action="<?php echo e(route('admin.reports.financial')); ?>" method="GET" class="flex flex-col sm:flex-row gap-4 items-center bg-white p-2 rounded-2xl shadow-[0px_4px_20px_rgba(61,28,2,0.06)]">
            <div class="flex items-center px-4 py-2">
                <span class="material-symbols-outlined text-outline mr-2 text-sm">calendar_month</span>
                <input type="date" name="date_from" value="<?php echo e($dateFrom); ?>" class="bg-transparent border-none text-primary font-label-md text-label-md focus:ring-0 p-0 cursor-pointer" />
            </div>
            <div class="flex items-center px-4 py-2 border-l border-outline-variant/30">
                <span class="material-symbols-outlined text-outline mr-2 text-sm">event</span>
                <input type="date" name="date_to" value="<?php echo e($dateTo); ?>" class="bg-transparent border-none text-primary font-label-md text-label-md focus:ring-0 p-0 cursor-pointer" />
            </div>
            <button type="submit" class="bg-primary-container hover:bg-primary-container/90 text-white px-6 py-2 rounded-xl font-label-md transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">search</span>
                Tampilkan
            </button>
        </form>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-lg mb-xl">
        
        <div class="glass-card rounded-2xl p-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-accent/5 rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="material-symbols-outlined text-accent text-3xl">payments</span>
                    <span class="text-xs font-label-sm text-success bg-success/10 px-2 py-1 rounded-full">+12.5%</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Total Penjualan</p>
                <p class="font-headline-md text-headline-md text-primary">Rp <?php echo e(number_format($totalSales, 0, ',', '.')); ?></p>
                <div class="mt-4 pt-4 border-t border-outline-variant/30">
                    <p class="text-xs text-on-surface-variant">Periode <?php echo e(\Carbon\Carbon::parse($dateFrom)->format('d M')); ?> - <?php echo e(\Carbon\Carbon::parse($dateTo)->format('d M Y')); ?></p>
                </div>
            </div>
        </div>

        
        <div class="glass-card rounded-2xl p-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-success/5 rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="material-symbols-outlined text-success text-3xl">account_balance_wallet</span>
                    <span class="text-xs font-label-sm text-success bg-success/10 px-2 py-1 rounded-full">+8.3%</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Total Pembayaran Masuk</p>
                <p class="font-headline-md text-headline-md text-success">Rp <?php echo e(number_format($totalPayments, 0, ',', '.')); ?></p>
                <div class="mt-4 pt-4 border-t border-outline-variant/30">
                    <p class="text-xs text-on-surface-variant">@__raw_block_0__{{ $collectionRate }}% dari total tagihan</p>
                </div>
            </div>
        </div>

        
        <div class="glass-card rounded-2xl p-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-primary-container/5 rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="material-symbols-outlined text-primary-container text-3xl">trending_up</span>
                    <span class="text-xs font-label-sm text-primary-container bg-primary-container/10 px-2 py-1 rounded-full">Avg</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Rata-rata per Hari</p>
                <p class="font-headline-md text-headline-md text-primary-container">Rp <?php echo e(number_format($salesByDay->avg('total'), 0, ',', '.')); ?></p>
                <div class="mt-4 pt-4 border-t border-outline-variant/30">
                    <p class="text-xs text-on-surface-variant"><?php echo e($salesByDay->count()); ?> hari aktif</p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
            <div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-1">Penjualan per Hari</h3>
                <p class="text-sm text-on-surface-variant">Detail transaksi harian dalam periode terpilih</p>
            </div>
            <button class="text-primary-container hover:bg-primary-container/5 px-4 py-2 rounded-lg font-label-sm transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">download</span>
                Export CSV
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low/50">
                    <tr>
                        <th class="px-lg py-4 font-label-sm text-label-sm text-on-surface-variant">Tanggal</th>
                        <th class="px-lg py-4 font-label-sm text-label-sm text-on-surface-variant text-right">Total Penjualan</th>
                        <th class="px-lg py-4 font-label-sm text-label-sm text-on-surface-variant text-right">Persentase</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    <?php $__empty_1 = true; $__currentLoopData = $salesByDay; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $maxTotal = $salesByDay->max('total');
                            $percentage = $maxTotal > 0 ? round(($day->total / $maxTotal) * 100, 1) : 0;
                        ?>
                        <tr class="hover:bg-surface-bright/50 transition-colors">
                            <td class="px-lg py-4">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-outline text-sm">calendar_today</span>
                                    <span class="font-body-sm text-body-sm text-primary"><?php echo e(\Carbon\Carbon::parse($day->sale_date)->format('d M Y')); ?></span>
                                </div>
                            </td>
                            <td class="px-lg py-4 text-right">
                                <span class="font-label-md text-label-md text-primary">Rp <?php echo e(number_format($day->total, 0, ',', '.')); ?></span>
                            </td>
                            <td class="px-lg py-4">
                                <div class="flex items-center gap-3 justify-end">
                                    <div class="w-32 h-2 bg-surface-container rounded-full overflow-hidden">
                                        <div class="h-full bg-accent rounded-full" style="width: <?php echo e($percentage); ?>%"></div>
                                    </div>
                                    <span class="text-xs font-label-sm text-on-surface-variant w-12 text-right"><?php echo e($percentage); ?>%</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="3" class="px-lg py-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">inbox</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada data penjualan untuk periode ini</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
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
<?php /**PATH D:\repo\kopi\laravel-kopi\resources\views/pages/admin/reports/financial.blade.php ENDPATH**/ ?>